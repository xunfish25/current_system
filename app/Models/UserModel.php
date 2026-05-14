<?php

namespace App\Models;

use PDO;

class UserModel {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function registerUser($firstName, $lastName, $email, $passwordHash, $verificationToken) {
        $stmt = $this->db->prepare("
            INSERT INTO users (first_name, last_name, email, password_hash, verification_token) 
            VALUES (:first_name, :last_name, :email, :password_hash, :token)
        ");
        $stmt->bindParam(':first_name', $firstName, PDO::PARAM_STR);
        $stmt->bindParam(':last_name', $lastName, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':password_hash', $passwordHash, PDO::PARAM_STR);
        $stmt->bindParam(':token', $verificationToken, PDO::PARAM_STR);
        
        try {
            if ($stmt->execute()) {
                return $this->db->lastInsertId();
            }
        } catch (\PDOException $e) {
            // Error 1062 is duplicate entry (usually email)
            if ($e->errorInfo[1] == 1062) {
                return false;
            }
            throw $e; // Rethrow other actual database crashes
        }
        return false;
    }

    public function registerGoogleUser($firstName, $lastName, $email, $googleId) {
        $stmt = $this->db->prepare("
            INSERT INTO users (first_name, last_name, email, password_hash, google_id, is_verified) 
            VALUES (:first_name, :last_name, :email, '', :google_id, TRUE)
        ");
        $stmt->bindParam(':first_name', $firstName, PDO::PARAM_STR);
        $stmt->bindParam(':last_name', $lastName, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':google_id', $googleId, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function getUserByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function verifyUserEmail($token) {
        $stmt = $this->db->prepare("UPDATE users SET is_verified = TRUE, verification_token = NULL WHERE verification_token = :token");
        $stmt->bindParam(':token', $token, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    public function saveOtp($userId, $otpCode) {
        // OTP expires in 10 minutes
        $expires = date('Y-m-d H:i:s', strtotime('+10 minutes'));
        $stmt = $this->db->prepare("UPDATE users SET otp_code = :otp, otp_expires_at = :expires WHERE id = :id");
        $stmt->bindParam(':otp', $otpCode, PDO::PARAM_STR);
        $stmt->bindParam(':expires', $expires, PDO::PARAM_STR);
        $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function verifyOtp($userId, $otpCode) {
        $now = date('Y-m-d H:i:s');
        $stmt = $this->db->prepare("
            SELECT id FROM users 
            WHERE id = :id AND otp_code = :otp AND otp_expires_at >= :now
        ");
        $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':otp', $otpCode, PDO::PARAM_STR);
        $stmt->bindParam(':now', $now, PDO::PARAM_STR);
        $stmt->execute();
        
        if ($stmt->fetch()) {
            // Clear OTP upon success
            $this->db->query("UPDATE users SET otp_code = NULL, otp_expires_at = NULL WHERE id = {$userId}");
            return true;
        }
        return false;
    }
}
