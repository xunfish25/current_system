<?php

namespace App\Controllers;

use App\Models\ApplicationModel;
use App\Models\RoleModel;
use PDO;

class RecruitmentController {
    private $appModel;
    private $roleModel;

    public function __construct(PDO $db) {
        $this->appModel = new ApplicationModel($db);
        $this->roleModel = new RoleModel($db);
    }

    /**
     * Dispatch an elegant HTML email for the interview invite
     */
    public function inviteToInterview() {
        // Assume input is sanitized
        $applicationId = filter_input(INPUT_POST, 'application_id', FILTER_SANITIZE_NUMBER_INT);
        $date = filter_input(INPUT_POST, 'date', FILTER_SANITIZE_STRING);
        $time = filter_input(INPUT_POST, 'time', FILTER_SANITIZE_STRING);
        $platform = filter_input(INPUT_POST, 'platform', FILTER_SANITIZE_STRING);
        $link = filter_input(INPUT_POST, 'link', FILTER_SANITIZE_URL);
        $passcode = filter_input(INPUT_POST, 'passcode', FILTER_SANITIZE_STRING);

        if (!$applicationId || !$date || !$time || !$platform || !$link) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid inputs']);
            return;
        }

        $application = $this->appModel->getApplicationById($applicationId);
        if (!$application) {
            echo json_encode(['status' => 'error', 'message' => 'Application not found']);
            return;
        }

        $user = $this->appModel->getUserDetailsByApplicationId($applicationId);
        $job = $this->appModel->getJobByApplicationId($applicationId);

        // Update application status
        $this->appModel->updateStatus($applicationId, 'Interview_Scheduled');

        // Render Email Template
        ob_start();
        include __DIR__ . '/../Views/emails/interview_invite.php';
        $emailContent = ob_get_clean();

        // Send Email (Mocking the mail function)
        $subject = "Interview Invitation: " . $job['title'];
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: recruitment@heartifact.com\r\n";
        
        // mail($user['email'], $subject, $emailContent, $headers); // In a real scenario

        echo json_encode(['status' => 'success', 'message' => 'Interview invite sent']);
    }

    /**
     * Hire applicant, link them to the entity and set Granular RBAC Permissions
     */
    public function hireApplicant() {
        $applicationId = filter_input(INPUT_POST, 'application_id', FILTER_SANITIZE_NUMBER_INT);
        // Using json decode for an array of requested permissions from the UI
        $permissionsJson = $_POST['permissions'] ?? '[]';
        $permissions = json_decode($permissionsJson, true);
        
        if (!is_array($permissions)) {
            $permissions = [];
        }

        $application = $this->appModel->getApplicationById($applicationId);
        if (!$application) {
            echo json_encode(['status' => 'error', 'message' => 'Application not found']);
            return;
        }

        $user = $this->appModel->getUserDetailsByApplicationId($applicationId);
        $job = $this->appModel->getJobByApplicationId($applicationId);

        // Update application status
        $this->appModel->updateStatus($applicationId, 'Hired');

        // Update user's employment status with job title and studio assignment
        $updateUserStmt = $this->db->prepare("
            UPDATE users 
            SET hired_at_studio_id = ?, job_title = ?
            WHERE id = ?
        ");
        $updateUserStmt->execute([$job['entity_id'], $job['title'], $user['id']]);

        // RBAC Logic: Create a customized role for the hired user
        // e.g., "JobTitle - UserName" to allow granular uniqueness or a generic role
        $roleName = $job['title'] . ' (Hired)';
        $entityId = $job['entity_id'];
        
        $roleId = $this->roleModel->createRoleIfNotExist($roleName, $entityId);

        // Assign User to Role
        $this->roleModel->assignRoleToUser($user['id'], $roleId);

        // Assign requested permissions to the Role
        foreach ($permissions as $perm) {
            // Validate permission strictly if needed
            $sanitizedPerm = htmlspecialchars(strip_tags($perm));
            $this->roleModel->assignPermissionToRole($roleId, $sanitizedPerm);
        }

        echo json_encode(['status' => 'success', 'message' => 'Applicant hired and RBAC assigned']);
    }

    /**
     * Reject an applicant
     */
    public function rejectApplicant() {
        $applicationId = filter_input(INPUT_POST, 'application_id', FILTER_SANITIZE_NUMBER_INT);

        if ($this->appModel->updateStatus($applicationId, 'Rejected')) {
            echo json_encode(['status' => 'success', 'message' => 'Applicant rejected']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to reject applicant']);
        }
    }
}
