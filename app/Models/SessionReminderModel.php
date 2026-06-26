<?php

namespace App\Models;

use PDO;

class SessionReminderModel
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Run all pending reminder tiers. Intended for cron every 15 minutes.
     */
    public function processReminders(): array
    {
        $stats = ['48h' => 0, '24h' => 0, '2h' => 0, 'skipped' => 0, 'errors' => 0];

        $bookings = $this->getEligibleBookings();
        foreach ($bookings as $booking) {
            try {
                $hoursLeft = $this->hoursUntilShoot($booking);
                if ($hoursLeft <= 0) {
                    $stats['skipped']++;
                    continue;
                }

                if ($hoursLeft <= 2 && !(int) $booking['alert_2h_sent']) {
                    if ($this->dispatchTier($booking, '2h', $hoursLeft)) {
                        $stats['2h']++;
                    }
                } elseif ($hoursLeft <= 24 && !(int) $booking['alert_24h_sent']) {
                    if ($this->dispatchTier($booking, '24h', $hoursLeft)) {
                        $stats['24h']++;
                    }
                } elseif ($hoursLeft <= 48 && !(int) $booking['alert_48h_sent']) {
                    if ($this->dispatchTier($booking, '48h', $hoursLeft)) {
                        $stats['48h']++;
                    }
                } else {
                    $stats['skipped']++;
                }
            } catch (\Throwable $e) {
                $stats['errors']++;
                error_log('[SessionReminder] booking ' . ($booking['id'] ?? '?') . ': ' . $e->getMessage());
            }
        }

        return $stats;
    }

    /**
     * Late-booking guard: skip stale tiers when session is within 48h / 24h at create or confirm.
     */
    public function applyLateBookingGuard(int $bookingId): void
    {
        $booking = $this->getBookingById($bookingId);
        if (!$booking) {
            return;
        }

        $hoursLeft = $this->hoursUntilShoot($booking);
        if ($hoursLeft <= 0) {
            return;
        }

        $set48 = $hoursLeft < 48;
        $set24 = $hoursLeft < 24;

        if (!$set48 && !$set24) {
            return;
        }

        $sets = [];
        $params = [];
        if ($set48) {
            $sets[] = 'alert_48h_sent = 1';
        }
        if ($set24) {
            $sets[] = 'alert_24h_sent = 1';
        }
        $params[] = $bookingId;

        $sql = 'UPDATE client_bookings SET ' . implode(', ', $sets) . ', updated_at = NOW() WHERE id = ?';
        $this->db->prepare($sql)->execute($params);
    }

    public function parseBookingAddons(string $notes = null): array
    {
        $prices = [];
        if (empty($notes) || strpos($notes, '[Selected Add-ons]:') === false) {
            return $prices;
        }
        $parts = explode('[Selected Add-ons]:', $notes);
        if (count($parts) < 2) {
            return $prices;
        }
        foreach (explode("\n", $parts[1]) as $line) {
            $line = trim($line);
            if ($line === '' || strpos($line, '-') !== 0) {
                break;
            }
            if (preg_match('/\(\+₱([\d,\.]+)\)$/u', trim(substr($line, 1)), $m)) {
                $prices[] = (float) str_replace(',', '', $m[1]);
            }
        }
        return $prices;
    }

    public function getRemainingBalance(array $booking): float
    {
        $pkgPrice = (float) ($booking['package_price'] ?? 0);
        foreach ($this->parseBookingAddons($booking['notes'] ?? '') as $addon) {
            $pkgPrice += $addon;
        }
        $paid = (float) ($booking['reservation_fee'] ?? 0);
        if ($booking['payment_status'] === 'Full Payment') {
            return 0.0;
        }
        return max(0.0, round($pkgPrice - $paid, 2));
    }

    private function getEligibleBookings(): array
    {
        $stmt = $this->db->query("
            SELECT cb.*, sp.name AS package_name, sp.price AS package_price,
                   e.name AS studio_name, e.owner_id AS studio_owner_id
            FROM client_bookings cb
            LEFT JOIN studio_packages sp ON cb.package_id = sp.id
            JOIN entities e ON cb.studio_id = e.id
            WHERE cb.status IN ('CONFIRMED', 'IN_PROGRESS')
              AND cb.shoot_date >= CURDATE()
              AND (
                  cb.alert_48h_sent = 0 OR cb.alert_24h_sent = 0 OR cb.alert_2h_sent = 0
              )
            ORDER BY cb.shoot_date ASC, cb.shoot_time ASC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getBookingById(int $bookingId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT cb.*, sp.price AS package_price
            FROM client_bookings cb
            LEFT JOIN studio_packages sp ON cb.package_id = sp.id
            WHERE cb.id = ?
        ");
        $stmt->execute([$bookingId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function hoursUntilShoot(array $booking): float
    {
        $shootTime = $booking['shoot_time'] ?? '00:00:00';
        if ($shootTime === '00:00:00' || empty($shootTime)) {
            $shootTime = '09:00:00';
        }
        $shootDt = strtotime($booking['shoot_date'] . ' ' . $shootTime);
        if ($shootDt === false) {
            return -1;
        }
        return ($shootDt - time()) / 3600.0;
    }

    private function dispatchTier(array $booking, string $tier, float $hoursLeft): bool
    {
        if ($this->notificationAlreadyLogged((int) $booking['id'], $tier)) {
            $this->markAlertSent((int) $booking['id'], $tier);
            return false;
        }

        $balance = $this->getRemainingBalance($booking);
        $studioName = $booking['studio_name'] ?? 'Studio';
        $clientName = $booking['client_name'] ?? 'Client';
        $pkgLabel = $booking['package_name'] ?? $booking['shoot_type'] ?? 'your session';
        $shootLabel = date('M d, Y', strtotime($booking['shoot_date']));
        if (($booking['shoot_time'] ?? '') !== '00:00:00') {
            $shootLabel .= ' @ ' . date('g:i A', strtotime($booking['shoot_time']));
        }

        $priority = ($tier === '2h') ? 'high' : 'normal';
        $flagCol = 'alert_' . $tier . '_sent';

        if ($tier === '48h') {
            $customerTitle = 'Session in 2 Days';
            $customerMsg = "Upcoming session in 2 days! Please review your package details for {$pkgLabel} at {$studioName} on {$shootLabel}.";
            $adminTitle = '48h Session Reminder';
            $adminMsg = "Reminder: {$clientName}'s {$pkgLabel} session is in ~48 hours ({$shootLabel}).";
        } elseif ($tier === '24h') {
            $customerTitle = 'Session Tomorrow';
            $customerMsg = "Your photoshoot is tomorrow! {$pkgLabel} at {$studioName} — {$shootLabel}. Please confirm logistics and package details.";
            $adminTitle = '24h Session Reminder';
            $adminMsg = "Tomorrow: {$clientName} has {$pkgLabel} scheduled ({$shootLabel}).";
        } else {
            $customerTitle = 'See You Soon!';
            $customerMsg = "See you in 2 hours! Your {$pkgLabel} session at {$studioName} starts {$shootLabel}.";
            $adminTitle = 'Final 2h Session Alert';
            $adminMsg = "High priority: {$clientName}'s session starts in ~2 hours ({$shootLabel}).";
        }

        $customerHtml = $this->buildCustomerHtml($customerMsg, $balance, (int) $booking['id'], $tier);
        if ($balance > 0 && in_array($tier, ['48h', '24h'], true)) {
            $balanceFmt = number_format($balance, 2);
            $customerMsg .= " You still have an outstanding balance of ₱{$balanceFmt}. Settle Balance Now: /current-system/bookings";
        }

        $this->db->beginTransaction();
        try {
            if (!empty($booking['client_user_id'])) {
                $this->insertNotification(
                    (int) $booking['id'],
                    (int) $booking['studio_id'],
                    (int) $booking['client_user_id'],
                    'customer',
                    $tier,
                    $priority,
                    $customerTitle,
                    $customerMsg,
                    $customerHtml,
                    $balance > 0 ? $balance : null
                );
            }

            $ownerId = (int) ($booking['studio_owner_id'] ?? 0);
            if ($ownerId > 0) {
                $this->insertNotification(
                    (int) $booking['id'],
                    (int) $booking['studio_id'],
                    $ownerId,
                    'studio_admin',
                    $tier,
                    $priority,
                    $adminTitle,
                    $adminMsg,
                    htmlspecialchars($adminMsg, ENT_QUOTES, 'UTF-8'),
                    null
                );
            }

            $this->db->prepare("UPDATE client_bookings SET {$flagCol} = 1, updated_at = NOW() WHERE id = ?")
                ->execute([(int) $booking['id']]);

            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    private function buildCustomerHtml(string $baseMessage, float $balance, int $bookingId, string $tier): string
    {
        $html = '<p>' . htmlspecialchars($baseMessage, ENT_QUOTES, 'UTF-8') . '</p>';
        if ($balance > 0 && in_array($tier, ['48h', '24h'], true)) {
            $fmt = number_format($balance, 2);
            $html .= '<p style="margin-top:10px;">You still have an outstanding balance of '
                . '<span style="font-family:\'Roboto Mono\',monospace;color:#10b981;font-weight:700;">₱'
                . htmlspecialchars($fmt, ENT_QUOTES, 'UTF-8') . '</span>. '
                . '<a href="/current-system/bookings?settle=' . $bookingId . '" '
                . 'style="color:#10b981;font-weight:700;text-decoration:none;">Settle Balance Now</a>.</p>';
        }
        return $html;
    }

    private function insertNotification(
        int $bookingId,
        int $studioId,
        ?int $recipientUserId,
        string $role,
        ?string $tier,
        string $priority,
        string $title,
        string $message,
        string $messageHtml,
        ?float $remainingBalance,
        string $notificationType = 'session_reminder'
    ): void {
        $stmt = $this->db->prepare("
            INSERT INTO system_notifications
                (booking_id, studio_id, recipient_user_id, recipient_role, tier, priority,
                 title, message, message_html, remaining_balance, notification_type)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $bookingId, $studioId, $recipientUserId, $role, $tier, $priority,
            $title, $message, $messageHtml, $remainingBalance, $notificationType
        ]);
    }

    private function notificationAlreadyLogged(int $bookingId, string $tier): bool
    {
        $stmt = $this->db->prepare("
            SELECT id FROM system_notifications
            WHERE booking_id = ? AND tier = ?
            LIMIT 1
        ");
        $stmt->execute([$bookingId, $tier]);
        return (bool) $stmt->fetchColumn();
    }

    private function markAlertSent(int $bookingId, string $tier): void
    {
        $flagCol = 'alert_' . $tier . '_sent';
        $this->db->prepare("UPDATE client_bookings SET {$flagCol} = 1, updated_at = NOW() WHERE id = ?")
            ->execute([$bookingId]);
    }

    public function getNotificationsForUser(int $userId, string $role, int $limit = 20): array
    {
        $stmt = $this->db->prepare("
            SELECT sn.*, cb.client_name, cb.shoot_date, cb.shoot_time
            FROM system_notifications sn
            LEFT JOIN client_bookings cb ON sn.booking_id = cb.id
            WHERE sn.recipient_user_id = ?
              AND sn.recipient_role = ?
            ORDER BY sn.created_at DESC
            LIMIT ?
        ");
        $stmt->bindValue(1, $userId, PDO::PARAM_INT);
        $stmt->bindValue(2, $role, PDO::PARAM_STR);
        $stmt->bindValue(3, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUnreadCount(int $userId, string $role): int
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM system_notifications
            WHERE recipient_user_id = ? AND recipient_role = ? AND is_read = 0
        ");
        $stmt->execute([$userId, $role]);
        return (int) $stmt->fetchColumn();
    }

    public function getPendingToasts(int $userId): array
    {
        $stmt = $this->db->prepare("
            SELECT * FROM system_notifications
            WHERE recipient_user_id = ?
              AND recipient_role = 'studio_admin'
              AND priority = 'high'
              AND toast_dismissed = 0
            ORDER BY created_at DESC
            LIMIT 5
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function markRead(int $notificationId, int $userId): bool
    {
        $stmt = $this->db->prepare("
            UPDATE system_notifications SET is_read = 1
            WHERE id = ? AND recipient_user_id = ?
        ");
        return $stmt->execute([$notificationId, $userId]);
    }

    public function markAllRead(int $userId, string $role): bool
    {
        $stmt = $this->db->prepare("
            UPDATE system_notifications SET is_read = 1
            WHERE recipient_user_id = ? AND recipient_role = ? AND is_read = 0
        ");
        return $stmt->execute([$userId, $role]);
    }

    public function dismissToast(int $notificationId, int $userId): bool
    {
        $stmt = $this->db->prepare("
            UPDATE system_notifications SET toast_dismissed = 1, is_read = 1
            WHERE id = ? AND recipient_user_id = ?
        ");
        return $stmt->execute([$notificationId, $userId]);
    }

    private function getBookingWithStudio(int $bookingId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT cb.*, sp.name AS package_name, sp.price AS package_price,
                   e.name AS studio_name, e.owner_id AS studio_owner_id
            FROM client_bookings cb
            LEFT JOIN studio_packages sp ON cb.package_id = sp.id
            JOIN entities e ON cb.studio_id = e.id
            WHERE cb.id = ?
        ");
        $stmt->execute([$bookingId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    private function hasCustomerNotification(int $bookingId, int $userId, string $notificationType): bool
    {
        $stmt = $this->db->prepare("
            SELECT id FROM system_notifications
            WHERE booking_id = ? AND recipient_user_id = ? AND recipient_role = 'customer'
              AND notification_type = ?
            LIMIT 1
        ");
        $stmt->execute([$bookingId, $userId, $notificationType]);
        return (bool) $stmt->fetchColumn();
    }

    public function notifyBookingConfirmed(int $bookingId): void
    {
        $booking = $this->getBookingWithStudio($bookingId);
        if (!$booking || empty($booking['client_user_id'])) {
            return;
        }
        $userId = (int) $booking['client_user_id'];
        if ($this->hasCustomerNotification($bookingId, $userId, 'booking_confirmed')) {
            return;
        }

        $studioName = $booking['studio_name'] ?? 'Studio';
        $pkg = $booking['package_name'] ?? $booking['shoot_type'] ?? 'your session';
        $shootLabel = date('M d, Y', strtotime($booking['shoot_date']));
        if (($booking['shoot_time'] ?? '') !== '00:00:00') {
            $shootLabel .= ' @ ' . date('g:i A', strtotime($booking['shoot_time']));
        }

        $title = 'Booking Confirmed';
        $message = "Your booking at {$studioName} for {$pkg} is confirmed for {$shootLabel}.";
        $html = '<p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>'
            . '<p style="margin-top:8px;"><a href="/current-system/bookings" style="color:#10b981;font-weight:700;">View My Bookings</a></p>';

        $this->insertNotification(
            $bookingId,
            (int) $booking['studio_id'],
            $userId,
            'customer',
            null,
            'normal',
            $title,
            $message,
            $html,
            null,
            'booking_confirmed'
        );
    }

    public function notifyPaymentSuccess(int $bookingId, float $amount, bool $isBalancePayment = false): void
    {
        $booking = $this->getBookingWithStudio($bookingId);
        if (!$booking || empty($booking['client_user_id'])) {
            return;
        }
        $userId = (int) $booking['client_user_id'];
        $type = $isBalancePayment ? 'payment_balance' : 'payment_success';
        if ($this->hasCustomerNotification($bookingId, $userId, $type)) {
            return;
        }

        $fmt = number_format($amount, 2);
        $studioName = $booking['studio_name'] ?? 'Studio';
        $title = $isBalancePayment ? 'Balance Payment Received' : 'Payment Successful';
        $message = $isBalancePayment
            ? "We received your balance payment of ₱{$fmt} for your booking at {$studioName}."
            : "Payment of ₱{$fmt} received for your booking at {$studioName}. Thank you!";

        $html = '<p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>'
            . '<p style="margin-top:8px;">Amount: <span style="font-family:\'Roboto Mono\',monospace;color:#10b981;font-weight:700;">₱'
            . htmlspecialchars($fmt, ENT_QUOTES, 'UTF-8') . '</span></p>'
            . '<p><a href="/current-system/receipt/view?booking_id=' . $bookingId . '" style="color:#10b981;font-weight:700;">View Receipt</a>'
            . ' · <a href="/current-system/bookings" style="color:#10b981;font-weight:700;">My Bookings</a></p>';

        $this->insertNotification(
            $bookingId,
            (int) $booking['studio_id'],
            $userId,
            'customer',
            null,
            'normal',
            $title,
            $message,
            $html,
            null,
            $type
        );
    }

    public function notifyStudioPaymentReceived(int $bookingId, float $amount, bool $isBalancePayment = false): void
    {
        $booking = $this->getBookingWithStudio($bookingId);
        if (!$booking) {
            return;
        }
        $ownerId = (int) ($booking['studio_owner_id'] ?? 0);
        if ($ownerId <= 0) {
            return;
        }

        $type = $isBalancePayment ? 'payment_balance' : 'payment_success';
        $stmt = $this->db->prepare("
            SELECT id FROM system_notifications
            WHERE booking_id = ? AND recipient_user_id = ? AND recipient_role = 'studio_admin'
              AND notification_type = ? LIMIT 1
        ");
        $stmt->execute([$bookingId, $ownerId, $type]);
        if ($stmt->fetchColumn()) {
            return;
        }

        $fmt = number_format($amount, 2);
        $clientName = $booking['client_name'] ?? 'Client';
        $title = $isBalancePayment ? 'Balance Payment Received' : 'Payment Received';
        $message = "{$clientName} paid ₱{$fmt}" . ($isBalancePayment ? ' (remaining balance).' : ' via PayMongo.');

        $this->insertNotification(
            $bookingId,
            (int) $booking['studio_id'],
            $ownerId,
            'studio_admin',
            null,
            'normal',
            $title,
            $message,
            htmlspecialchars($message, ENT_QUOTES, 'UTF-8'),
            null,
            $type
        );
    }
}
