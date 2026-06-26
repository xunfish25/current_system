<?php
/**
 * Session reminder cron — run every 15 minutes.
 *
 * Windows Task Scheduler:
 *   php C:\xampp\htdocs\current-system\cron\session_reminders.php
 *
 * HTTP (with secret):
 *   GET /current-system/api/cron/session-reminders?key=HeartifactCron2026
 */

require_once __DIR__ . '/../app/config/env_loader.php';

$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbName = getenv('DB_NAME') ?: 'current-system';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') ?: '';

try {
    $db = new PDO("mysql:host={$dbHost};dbname={$dbName};charset=utf8", $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    require_once __DIR__ . '/../app/Models/SessionReminderModel.php';
    require_once __DIR__ . '/../app/Controllers/NotificationController.php';
    (new \App\Controllers\NotificationController($db))->runSessionReminders();
} catch (Throwable $e) {
    fwrite(STDERR, '[CRON ERROR] ' . $e->getMessage() . PHP_EOL);
    exit(1);
}
