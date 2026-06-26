<?php

namespace App\Models;

use PDO;

class ProfileTrafficModel
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function ensureTables(): void
    {
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS `studio_profile_traffic` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `entity_id` INT NOT NULL,
                `visitor_ip` VARCHAR(45) NOT NULL,
                `session_token` VARCHAR(128) NULL,
                `viewed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX `idx_entity_viewed` (`entity_id`, `viewed_at`),
                INDEX `idx_entity_visitor` (`entity_id`, `visitor_ip`, `viewed_at`)
            )
        ");
    }

    /**
     * Record a profile view unless the same IP or session already visited within 24h (anti-spam).
     */
    public function recordView(int $entityId, string $visitorIp, ?string $sessionToken): bool
    {
        $this->ensureTables();

        $checkSql = "
            SELECT COUNT(*) FROM studio_profile_traffic
            WHERE entity_id = ?
              AND viewed_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
              AND (visitor_ip = ? OR (session_token IS NOT NULL AND session_token = ?))
        ";
        $check = $this->db->prepare($checkSql);
        $check->execute([$entityId, $visitorIp, $sessionToken ?: '']);
        if ((int) $check->fetchColumn() > 0) {
            return false;
        }

        $insert = $this->db->prepare("
            INSERT INTO studio_profile_traffic (entity_id, visitor_ip, session_token)
            VALUES (?, ?, ?)
        ");
        return $insert->execute([$entityId, $visitorIp, $sessionToken ?: null]);
    }

    public function getStats(int $entityId): array
    {
        $this->ensureTables();

        $stmt = $this->db->prepare("SELECT COUNT(*) FROM studio_profile_traffic WHERE entity_id = ?");
        $stmt->execute([$entityId]);
        $totalViews = (int) $stmt->fetchColumn();

        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM studio_profile_traffic
            WHERE entity_id = ? AND viewed_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
        ");
        $stmt->execute([$entityId]);
        $clicks24h = (int) $stmt->fetchColumn();

        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM client_bookings
            WHERE studio_id = ? AND status IN ('INQUIRY', 'Inquiry')
        ");
        $stmt->execute([$entityId]);
        $packageInquiries = (int) $stmt->fetchColumn();

        return [
            'total_views' => $totalViews,
            'clicks_24h' => $clicks24h,
            'package_inquiries' => $packageInquiries,
        ];
    }
}
