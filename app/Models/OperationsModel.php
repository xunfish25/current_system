<?php

namespace App\Models;

use PDO;

class OperationsModel {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    // Packages
    public function addPackage($entityId, $name, $category, $description, $price, $duration, $pax, $turnaroundTime, $inclusions, $sampleImages, $addOns) {
        $stmt = $this->db->prepare("
            INSERT INTO studio_packages 
                (entity_id, name, category, description, price, duration, pax, turnaround_time, inclusions, sample_images, add_ons) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $entityId, $name, $category, $description, $price,
            $duration, $pax, $turnaroundTime,
            json_encode($inclusions),
            json_encode($sampleImages),
            json_encode($addOns)
        ]);
    }

    public function updatePackage($packageId, $entityId, $name, $category, $description, $price, $duration, $pax, $turnaroundTime, $inclusions, $sampleImages, $addOns) {
        $stmt = $this->db->prepare("
            UPDATE studio_packages 
            SET name=?, category=?, description=?, price=?, duration=?, pax=?, 
                turnaround_time=?, inclusions=?, sample_images=?, add_ons=?
            WHERE id=? AND entity_id=?
        ");
        $stmt->execute([
            $name, $category, $description, $price,
            $duration, $pax, $turnaroundTime,
            json_encode($inclusions),
            json_encode($sampleImages),
            json_encode($addOns),
            $packageId, $entityId
        ]);
        return $stmt->rowCount();
    }

    public function getPackage($packageId, $entityId) {
        $stmt = $this->db->prepare("SELECT * FROM studio_packages WHERE id = ? AND entity_id = ?");
        $stmt->execute([$packageId, $entityId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function deletePackage($packageId, $entityId) {
        $stmt = $this->db->prepare("DELETE FROM studio_packages WHERE id = ? AND entity_id = ?");
        return $stmt->execute([$packageId, $entityId]);
    }

    public function togglePackageStatus($packageId, $entityId, $status) {
        $stmt = $this->db->prepare("UPDATE studio_packages SET is_active = ? WHERE id = ? AND entity_id = ?");
        return $stmt->execute([$status, $packageId, $entityId]);
    }

    public function getPackages($entityId) {
        $stmt = $this->db->prepare("SELECT * FROM studio_packages WHERE entity_id = ? ORDER BY created_at DESC");
        $stmt->execute([$entityId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Inventory
    public function addInventoryItem($entityId, $name, $qty, $condition, $purchaseDate, $price) {
        $stmt = $this->db->prepare("INSERT INTO inventory_items (entity_id, item_name, quantity, item_condition, purchase_date, price) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$entityId, $name, $qty, $condition, $purchaseDate, $price]);
    }

    public function getInventory($entityId) {
        $stmt = $this->db->prepare("SELECT * FROM inventory_items WHERE entity_id = ? ORDER BY purchase_date DESC");
        $stmt->execute([$entityId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Bookings (Unified)
    public function addBooking($entityId, $customerId, $packageId, $scheduledDate, $scheduledTime, $notes) {
        // Fetch user details for the interactive table structure
        $uStmt = $this->db->prepare("SELECT first_name, last_name, email, phone FROM users WHERE id = ?");
        $uStmt->execute([$customerId]);
        $user = $uStmt->fetch(PDO::FETCH_ASSOC);
        $clientName = $user ? ($user['first_name'] . ' ' . $user['last_name']) : 'Manual Booking';
        $email = $user['email'] ?? '';
        $phone = $user['phone'] ?? '';

        // Get package name as shoot type
        $pStmt = $this->db->prepare("SELECT name FROM studio_packages WHERE id = ?");
        $pStmt->execute([$packageId]);
        $shootType = $pStmt->fetchColumn() ?: 'Manual';

        $stmt = $this->db->prepare("
            INSERT INTO client_bookings 
                (studio_id, package_id, client_user_id, client_name, client_email, client_phone, 
                 shoot_type, shoot_date, shoot_time, status, reservation_fee, payment_status, notes, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'INQUIRY', 0.00, 'unpaid', ?, NOW())
        ");
        return $stmt->execute([
            $entityId, $packageId, $customerId, $clientName, $email, $phone, 
            $shootType, $scheduledDate, $scheduledTime ?: '00:00:00', $notes
        ]);
    }

    public function getBookings($entityId) {
        $stmt = $this->db->prepare("
            SELECT cb.*, sp.name as package_name, sp.price as package_price
            FROM client_bookings cb
            LEFT JOIN studio_packages sp ON cb.package_id = sp.id
            WHERE cb.studio_id = ?
            ORDER BY cb.shoot_date ASC, cb.shoot_time ASC
        ");
        $stmt->execute([$entityId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateBookingStatus($bookingId, $status) {
        $stmt = $this->db->prepare("UPDATE client_bookings SET status = ?, updated_at = NOW() WHERE id = ?");
        return $stmt->execute([$status, $bookingId]);
    }
}
