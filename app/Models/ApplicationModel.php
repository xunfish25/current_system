<?php

namespace App\Models;

use PDO;

class ApplicationModel {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function getApplicationById($applicationId) {
        $stmt = $this->db->prepare("SELECT * FROM job_applications WHERE id = :id");
        $stmt->bindParam(':id', $applicationId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateStatus($applicationId, $status) {
        $stmt = $this->db->prepare("UPDATE job_applications SET status = :status WHERE id = :id");
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->bindParam(':id', $applicationId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function getJobByApplicationId($applicationId) {
        $stmt = $this->db->prepare("
            SELECT j.* FROM jobs j
            JOIN job_applications ja ON j.id = ja.job_id
            WHERE ja.id = :id
        ");
        $stmt->bindParam(':id', $applicationId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getUserDetailsByApplicationId($applicationId) {
        $stmt = $this->db->prepare("
            SELECT u.* FROM users u
            JOIN job_applications ja ON u.id = ja.user_id
            WHERE ja.id = :id
        ");
        $stmt->bindParam(':id', $applicationId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
