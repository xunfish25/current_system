<?php

namespace App\Controllers;

use App\Models\SessionReminderModel;
use PDO;

class NotificationController
{
    private $db;
    private $model;

    public function __construct(PDO $db)
    {
        require_once __DIR__ . '/../Models/SessionReminderModel.php';
        $this->db = $db;
        $this->model = new SessionReminderModel($db);
    }

    public function listNotifications()
    {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $role = $_GET['role'] ?? 'studio_admin';
        if (!in_array($role, ['customer', 'studio_admin'], true)) {
            $role = 'studio_admin';
        }

        $items = $this->model->getNotificationsForUser((int) $_SESSION['user_id'], $role, 30);
        echo json_encode(['status' => 'success', 'notifications' => $items]);
    }

    public function unreadCount()
    {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'count' => 0]);
            return;
        }

        $role = $_GET['role'] ?? 'studio_admin';
        if (!in_array($role, ['customer', 'studio_admin'], true)) {
            $role = 'studio_admin';
        }

        $count = $this->model->getUnreadCount((int) $_SESSION['user_id'], $role);
        echo json_encode(['status' => 'success', 'count' => $count]);
    }

    public function pendingToasts()
    {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'toasts' => []]);
            return;
        }

        $toasts = $this->model->getPendingToasts((int) $_SESSION['user_id']);
        echo json_encode(['status' => 'success', 'toasts' => $toasts]);
    }

    public function markRead()
    {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error']);
            return;
        }

        $id = (int) ($_POST['notification_id'] ?? 0);
        if ($id && $this->model->markRead($id, (int) $_SESSION['user_id'])) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error']);
        }
    }

    public function markAllRead()
    {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error']);
            return;
        }

        $role = $_POST['role'] ?? 'studio_admin';
        $ok = $this->model->markAllRead((int) $_SESSION['user_id'], $role);
        echo json_encode(['status' => $ok ? 'success' : 'error']);
    }

    public function dismissToast()
    {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error']);
            return;
        }

        $id = (int) ($_POST['notification_id'] ?? 0);
        if ($id && $this->model->dismissToast($id, (int) $_SESSION['user_id'])) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error']);
        }
    }

    /**
     * Cron entry — CLI or HTTP with CRON_SECRET.
     */
    public function runSessionReminders()
    {
        $isCli = (php_sapi_name() === 'cli');
        if (!$isCli) {
            header('Content-Type: application/json');
            $secret = getenv('CRON_SECRET') ?: 'HeartifactCron2026';
            $provided = $_GET['key'] ?? $_SERVER['HTTP_X_CRON_KEY'] ?? '';
            if (!hash_equals($secret, (string) $provided)) {
                http_response_code(403);
                echo json_encode(['status' => 'error', 'message' => 'Forbidden']);
                return;
            }
        }

        $stats = $this->model->processReminders();
        $payload = ['status' => 'success', 'stats' => $stats, 'ran_at' => date('c')];

        if ($isCli) {
            echo json_encode($payload, JSON_PRETTY_PRINT) . PHP_EOL;
        } else {
            echo json_encode($payload);
        }
    }
}
