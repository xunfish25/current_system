<?php

namespace App\Models;

use PDO;

class RoleModel {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function getRoleByNameAndEntity($roleName, $entityId) {
        $stmt = $this->db->prepare("SELECT * FROM entity_roles WHERE role_name = :role_name AND entity_id = :entity_id");
        $stmt->bindParam(':role_name', $roleName, PDO::PARAM_STR);
        $stmt->bindParam(':entity_id', $entityId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function assignRoleToUser($userId, $roleId) {
        $stmt = $this->db->prepare("INSERT IGNORE INTO entity_user_roles (user_id, role_id) VALUES (:user_id, :role_id)");
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':role_id', $roleId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function createRoleIfNotExist($roleName, $entityId) {
        $existing = $this->getRoleByNameAndEntity($roleName, $entityId);
        if ($existing) {
            return $existing['id'];
        }

        $stmt = $this->db->prepare("INSERT INTO entity_roles (entity_id, role_name) VALUES (:entity_id, :role_name)");
        $stmt->bindParam(':entity_id', $entityId, PDO::PARAM_INT);
        $stmt->bindParam(':role_name', $roleName, PDO::PARAM_STR);
        $stmt->execute();
        
        return $this->db->lastInsertId();
    }

    public function assignPermissionToRole($roleId, $permissionName) {
        $stmt = $this->db->prepare("INSERT IGNORE INTO entity_permissions (role_id, permission_name) VALUES (:role_id, :permission_name)");
        $stmt->bindParam(':role_id', $roleId, PDO::PARAM_INT);
        $stmt->bindParam(':permission_name', $permissionName, PDO::PARAM_STR);
        return $stmt->execute();
    }
}
