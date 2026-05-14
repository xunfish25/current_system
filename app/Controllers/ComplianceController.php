<?php

namespace App\Controllers;

use App\Models\ComplianceModel;
use PDO;

class ComplianceController {
    private $complianceModel;

    public function __construct(PDO $db) {
        $this->complianceModel = new ComplianceModel($db);
    }

    public function uploadComplianceDocs() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $userId = $_SESSION['user_id'];
        
        // Check if an application already exists
        $existingApp = $this->complianceModel->getApplicationByUserId($userId);
        
        $roleRequested = $existingApp ? $existingApp['role_requested'] : htmlspecialchars($_POST['role_requested'] ?? '', ENT_QUOTES, 'UTF-8');

        if (!$existingApp && !in_array($roleRequested, ['Studio_Owner', 'Supplier'])) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid role requested']);
            return;
        }

        $uploadDir = __DIR__ . '/../../storage/compliance/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $profileData = [
            'contact_details' => $_POST['contact_details'] ?? '',
            'business_name' => $_POST['business_name'] ?? '',
            'region' => $_POST['region'] ?? '',
            'province' => $_POST['province'] ?? '',
            'city' => $_POST['city'] ?? '',
            'barangay' => $_POST['barangay'] ?? '',
            'postal_code' => $_POST['postal_code'] ?? '',
            'street_address' => $_POST['street_address'] ?? ''
        ];
        $profileJson = json_encode($profileData);

        $documentsJson = $existingApp ? json_decode($existingApp['documents_json'], true) : [];
        $documents = ['dti', 'mayors_permit', 'form_2303'];
        
        $filesUploaded = 0;

        foreach ($documents as $docField) {
            if (isset($_FILES[$docField]) && $_FILES[$docField]['error'] === UPLOAD_ERR_OK) {
                // --- STRICT VALIDATION (PDF, PNG, JPG) ---
                $tmpPath = $_FILES[$docField]['tmp_name'];
                
                $extension = strtolower(pathinfo($_FILES[$docField]['name'], PATHINFO_EXTENSION));
                $allowedExtensions = ['pdf', 'png', 'jpg', 'jpeg'];
                if (!in_array($extension, $allowedExtensions)) {
                    echo json_encode(['status' => 'error', 'message' => "File {$docField} must be a PDF, PNG, or JPG."]);
                    return;
                }

                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mimeType = finfo_file($finfo, $tmpPath);
                finfo_close($finfo);

                $allowedMimeTypes = ['application/pdf', 'image/png', 'image/jpeg'];
                if (!in_array($mimeType, $allowedMimeTypes)) {
                    echo json_encode(['status' => 'error', 'message' => "Invalid MIME type for {$docField}."]);
                    return;
                }

                $handle = fopen($tmpPath, 'rb');
                $magicBytes = fread($handle, 4);
                fclose($handle);
                
                $isValidMagic = false;
                if ($extension === 'pdf' && $magicBytes === '%PDF') $isValidMagic = true;
                if ($extension === 'png' && $magicBytes === "\x89PNG") $isValidMagic = true;
                if (in_array($extension, ['jpg', 'jpeg']) && substr($magicBytes, 0, 3) === "\xFF\xD8\xFF") $isValidMagic = true;

                if (!$isValidMagic) {
                    echo json_encode(['status' => 'error', 'message' => "File signature mismatch for {$docField}."]);
                    return;
                }

                $safeFileName = sprintf('%s_%s_%s.%s', $userId, $docField, bin2hex(random_bytes(8)), $extension);
                $destination = $uploadDir . $safeFileName;

                if (move_uploaded_file($tmpPath, $destination)) {
                    // If replacing an old file in a revision, delete the old file securely
                    if (isset($documentsJson[$docField]) && file_exists($documentsJson[$docField])) {
                        unlink($documentsJson[$docField]);
                    }
                    $documentsJson[$docField] = $destination;
                    $filesUploaded++;
                } else {
                    echo json_encode(['status' => 'error', 'message' => "Failed to save {$docField}"]);
                    return;
                }
            } else if (!$existingApp) {
                // If it's a new application, all 3 are required
                echo json_encode(['status' => 'error', 'message' => "Missing or invalid file for {$docField}"]);
                return;
            }
        }

        if ($existingApp) {
            // In a revision, they might only update the profile fields and upload 0 files.
            $this->complianceModel->updateApplicationDocuments($existingApp['id'], json_encode($documentsJson), $profileJson);
            echo json_encode(['status' => 'success', 'message' => 'Revisions submitted successfully.', 'redirect' => '/current-system/my-application']);
        } else {
            // New Application
            $this->complianceModel->saveApplication($userId, $roleRequested, json_encode($documentsJson), $profileJson);
            echo json_encode(['status' => 'success', 'message' => 'Compliance packet submitted successfully.', 'redirect' => '/current-system/my-application']);
        }
    }

    public function adminReviewApplication() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $appId = $input['application_id'] ?? null;
        $action = $input['action'] ?? null; // 'approve' or 'revision'
        $adminNotes = $input['admin_notes'] ?? '';

        if (!$appId || !in_array($action, ['approve', 'revision'])) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid parameters']);
            return;
        }

        $application = $this->complianceModel->getApplicationById($appId);
        if (!$application) {
            echo json_encode(['status' => 'error', 'message' => 'Application not found']);
            return;
        }

        if ($action === 'approve') {
            $success = $this->complianceModel->approveApplication($appId, $application['user_id'], $application['role_requested']);
            if ($success) {
                echo json_encode(['status' => 'success', 'message' => 'Application approved successfully.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to approve application.']);
            }
        } else if ($action === 'revision') {
            if (empty(trim($adminNotes))) {
                echo json_encode(['status' => 'error', 'message' => 'Admin notes are required for revision requests.']);
                return;
            }

            // Append notes if they exist
            $existingNotes = $application['admin_notes'];
            $timestamp = date('Y-m-d H:i:s');
            $newNote = "[{$timestamp}] Admin: " . htmlspecialchars(trim($adminNotes));
            $combinedNotes = $existingNotes ? $existingNotes . "\n\n" . $newNote : $newNote;

            $this->complianceModel->updateApplicationStatus($appId, 'revision', $combinedNotes);
            echo json_encode(['status' => 'success', 'message' => 'Revision requested successfully.']);
        }
    }

    public function getPendingList() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
            http_response_code(403);
            return;
        }

        $applications = $this->complianceModel->getPendingApplications();
        header('Content-Type: application/json');
        echo json_encode($applications);
    }
}
