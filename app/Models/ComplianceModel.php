<?php

namespace App\Models;

use PDO;

class ComplianceModel
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getApplicationByUserId($userId, $roleRequested = null)
    {
        if ($roleRequested) {
            $stmt = $this->db->prepare("SELECT * FROM compliance_applications WHERE user_id = :user_id AND role_requested = :role_requested ORDER BY created_at DESC LIMIT 1");
            $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
            $stmt->bindParam(':role_requested', $roleRequested, PDO::PARAM_STR);
        } else {
            $stmt = $this->db->prepare("SELECT * FROM compliance_applications WHERE user_id = :user_id ORDER BY created_at DESC LIMIT 1");
            $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function saveApplication($userId, $roleRequested, $documentsJson, $profileJson)
    {
        $stmt = $this->db->prepare("
            INSERT INTO compliance_applications (user_id, role_requested, documents_json, profile_json, status) 
            VALUES (:user_id, :role_requested, :documents_json, :profile_json, 'pending')
        ");

        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':role_requested', $roleRequested, PDO::PARAM_STR);
        $stmt->bindParam(':documents_json', $documentsJson, PDO::PARAM_STR);
        $stmt->bindParam(':profile_json', $profileJson, PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function updateApplicationDocuments($appId, $documentsJson, $profileJson)
    {
        $stmt = $this->db->prepare("
            UPDATE compliance_applications 
            SET documents_json = :documents_json, profile_json = :profile_json, status = 'pending' 
            WHERE id = :id
        ");

        $stmt->bindParam(':documents_json', $documentsJson, PDO::PARAM_STR);
        $stmt->bindParam(':profile_json', $profileJson, PDO::PARAM_STR);
        $stmt->bindParam(':id', $appId, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function getPendingApplications()
    {
        $stmt = $this->db->prepare("
            SELECT ca.*, CONCAT(u.first_name, ' ', u.last_name) AS name, u.email 
            FROM compliance_applications ca
            JOIN users u ON ca.user_id = u.id
            WHERE ca.status IN ('pending', 'revision')
            ORDER BY ca.created_at ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getApplicationById($appId)
    {
        $stmt = $this->db->prepare("
            SELECT ca.*, CONCAT(u.first_name, ' ', u.last_name) AS name, u.email 
            FROM compliance_applications ca
            JOIN users u ON ca.user_id = u.id
            WHERE ca.id = :id
        ");
        $stmt->bindParam(':id', $appId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateApplicationStatus($appId, $status, $adminNotes)
    {
        $stmt = $this->db->prepare("
            UPDATE compliance_applications 
            SET status = :status, admin_notes = :admin_notes 
            WHERE id = :id
        ");
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->bindParam(':admin_notes', $adminNotes, PDO::PARAM_STR);
        $stmt->bindParam(':id', $appId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function approveApplication($appId, $userId, $roleRequested)
    {
        $this->db->beginTransaction();
        try {
            $stmt1 = $this->db->prepare("UPDATE compliance_applications SET status = 'approved' WHERE id = :id");
            $stmt1->bindParam(':id', $appId, PDO::PARAM_INT);
            $stmt1->execute();

            if ($roleRequested === 'Studio_Owner') {
                $stmt2 = $this->db->prepare("UPDATE users SET is_studio_owner = TRUE WHERE id = :user_id");
            } else {
                $stmt2 = $this->db->prepare("UPDATE users SET is_supplier = TRUE WHERE id = :user_id");
            }
            $stmt2->bindParam(':user_id', $userId, PDO::PARAM_INT);
            $stmt2->execute();

            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
}
