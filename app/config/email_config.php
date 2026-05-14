<?php
/**
 * Email Configuration for Heartifact System
 * Handles email sending with fallback methods including PHPMailer
 */

// Load PHPMailer autoloader
require_once __DIR__ . '/../../vendor/autoload.php';

// Email configuration
define('EMAIL_FROM', getenv('EMAIL_FROM') ?: 'noreply@heartifact.com');
define('EMAIL_FROM_NAME', getenv('EMAIL_FROM_NAME') ?: 'Heartifact');
define('EMAIL_REPLY_TO', getenv('EMAIL_REPLY_TO') ?: 'contact@heartifact.com');

// SMTP Configuration (can be overridden)
define('SMTP_HOST', getenv('SMTP_HOST') ?: 'localhost');
define('SMTP_PORT', getenv('SMTP_PORT') ?: 1025); // Default for MailHog
define('SMTP_USERNAME', getenv('SMTP_USER') ?: '');
define('SMTP_PASSWORD', getenv('SMTP_PASS') ?: '');
define('SMTP_ENCRYPTION', getenv('SMTP_ENCRYPTION') ?: ''); // 'tls' or 'ssl' or empty for none

// Email sending class with fallback methods
class EmailService {
    private static $last_error = '';
    
    /**
     * Send email with multiple fallback methods
     */
    public static function sendEmail($to, $subject, $message, $isHtml = false) {
        self::$last_error = '';
        
        // Method 1: Try PHPMailer first (most reliable)
        if (self::sendPHPMailer($to, $subject, $message, $isHtml)) {
            return true;
        }
        
        // Method 2: Standard PHP mail with HTML
        if (self::sendPHPMail($to, $subject, $message, $isHtml)) {
            return true;
        }
        
        // Method 3: Plain text fallback
        if ($isHtml) {
            $plainMessage = self::htmlToText($message);
            if (self::sendPHPMail($to, $subject, $plainMessage, false)) {
                return true;
            }
        }
        
        // Method 4: Alternative headers
        if (self::sendAlternativeMail($to, $subject, $message, $isHtml)) {
            return true;
        }
        
        return false;
    }
    
    /**
     * PHPMailer method (most reliable)
     */
    private static function sendPHPMailer($to, $subject, $message, $isHtml = false) {
        try {
            // Check if PHPMailer is available
            if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
                self::$last_error = 'PHPMailer not available';
                return false;
            }
            
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            
            // Server settings
            $mail->isSMTP();
            $mail->Host = SMTP_HOST;
            $mail->SMTPAuth = !empty(SMTP_USERNAME);
            $mail->Username = SMTP_USERNAME;
            $mail->Password = SMTP_PASSWORD;
            $mail->SMTPSecure = SMTP_ENCRYPTION;
            $mail->Port = SMTP_PORT;
            
            // For local development with MailHog, disable authentication
            if (SMTP_HOST === 'localhost' && SMTP_PORT === 1025) {
                $mail->SMTPAuth = false;
            }
            
            // Recipients
            $mail->setFrom(EMAIL_FROM, EMAIL_FROM_NAME);
            $mail->addAddress($to);
            $mail->addReplyTo(EMAIL_REPLY_TO);
            
            // Content
            $mail->isHTML($isHtml);
            $mail->Subject = $subject;
            $mail->Body = $message;
            
            // Add plain text alternative for HTML emails
            if ($isHtml) {
                $mail->AltBody = self::htmlToText($message);
            }
            
            $mail->send();
            error_log("[EMAIL] PHPMailer success: Sent to $to");
            return true;
            
        } catch (\PHPMailer\PHPMailer\Exception $e) {
            self::$last_error = 'PHPMailer Error: ' . $e->getMessage();
            error_log("[EMAIL] PHPMailer failed: " . $e->getMessage());
            return false;
        } catch (Exception $e) {
            self::$last_error = 'PHPMailer Exception: ' . $e->getMessage();
            error_log("[EMAIL] PHPMailer exception: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Standard PHP mail method
     */
    private static function sendPHPMail($to, $subject, $message, $isHtml = false) {
        // Check if we're in local development and handle gracefully
        $isLocal = in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1']) || 
                   strpos($_SERVER['SERVER_NAME'] ?? '', '.local') !== false;
        
        if ($isLocal) {
            // For local development, try to use sendmail if available
            $sendmailPath = ini_get('sendmail_path');
            if (empty($sendmailPath) || !file_exists(str_replace(' -t -i', '', $sendmailPath))) {
                self::$last_error = 'Local development detected: No sendmail configured. Please configure sendmail or use a mail service like MailHog.';
                error_log("[EMAIL] Local development mail issue: " . self::$last_error);
                return false;
            }
        }
        
        $headers = "From: " . EMAIL_FROM . "\r\n";
        $headers .= "Reply-To: " . EMAIL_REPLY_TO . "\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
        
        if ($isHtml) {
            $headers .= "MIME-Version: 1.0\r\n";
            $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        }
        
        // Completely suppress all warnings and errors to prevent JSON corruption
        $originalErrorReporting = error_reporting(0);
        $result = mail($to, $subject, $message, $headers);
        error_reporting($originalErrorReporting);
        
        if (!$result) {
            $error = error_get_last();
            self::$last_error = $error['message'] ?? 'Unknown mail error';
            error_log("[EMAIL] PHP mail failed: " . self::$last_error);
        }
        
        return $result;
    }
    
    /**
     * Alternative mail method with different headers
     */
    private static function sendAlternativeMail($to, $subject, $message, $isHtml = false) {
        $simple_headers = "From: interviews@heartifact.com\r\n";
        $simple_headers .= "Reply-To: " . EMAIL_REPLY_TO . "\r\n";
        $simple_headers .= "Return-Path: " . EMAIL_FROM . "\r\n";
        $simple_headers .= "X-Priority: 3\r\n";
        $simple_headers .= "X-Mailer: Heartifact System v1.0\r\n";
        
        if ($isHtml) {
            $simple_headers .= "MIME-Version: 1.0\r\n";
            $simple_headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";
        } else {
            $simple_headers .= "Content-Type: text/plain; charset=ISO-8859-1\r\n";
        }
        
        // Suppress warnings to prevent JSON corruption
        $originalErrorReporting = error_reporting(0);
        $result = mail($to, $subject, $message, $simple_headers);
        error_reporting($originalErrorReporting);
        
        if (!$result) {
            error_log("[EMAIL] Alternative mail failed for: $to");
        }
        
        return $result;
    }
    
    /**
     * Convert HTML to plain text
     */
    private static function htmlToText($html) {
        // Simple HTML to text conversion
        $text = strip_tags($html);
        $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');
        $text = preg_replace('/\s+/', ' ', $text);
        return trim($text);
    }
    
    /**
     * Get last error
     */
    public static function getLastError() {
        return self::$last_error;
    }
    
    /**
     * Test email configuration
     */
    public static function testConfiguration($testEmail = null) {
        $results = [];
        
        // Test basic mail function
        $testTo = $testEmail ?: 'test@example.com';
        $testSubject = 'Heartifact Email Test';
        $testMessage = 'This is a test email from Heartifact system.';
        
        $results['php_mail_available'] = function_exists('mail');
        $results['phpmailer_available'] = class_exists('PHPMailer\PHPMailer\PHPMailer');
        $results['sendmail_path'] = ini_get('sendmail_path');
        $results['smtp_server'] = ini_get('SMTP');
        $results['smtp_port'] = ini_get('smtp_port');
        $results['is_local'] = in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1']) || 
                              strpos($_SERVER['SERVER_NAME'] ?? '', '.local') !== false;
        
        // Add PHPMailer SMTP configuration info
        $results['phpmailer_smtp'] = [
            'host' => SMTP_HOST,
            'port' => SMTP_PORT,
            'username' => SMTP_USERNAME ? 'configured' : 'not configured',
            'encryption' => SMTP_ENCRYPTION ?: 'none'
        ];
        
        // Add local development guidance
        if ($results['is_local']) {
            $results['local_setup_needed'] = true;
            $results['setup_instructions'] = [
                'Option 1: Install MailHog (recommended for local development)',
                'Option 2: Configure XAMPP sendmail to use Gmail SMTP',
                'Option 3: Use a service like Mailtrap.io'
            ];
            
            // Check for common local development setups
            if (empty($results['sendmail_path'])) {
                $results['sendmail_status'] = 'Not configured';
            } else {
                $sendmailBinary = str_replace(' -t -i', '', $results['sendmail_path']);
                $results['sendmail_status'] = file_exists($sendmailBinary) ? 'Found' : 'Missing';
            }
        }
        
        if ($results['php_mail_available']) {
            $results['test_send'] = self::sendPHPMail($testTo, $testSubject, $testMessage, false);
            $results['last_error'] = self::$last_error;
        }
        
        return $results;
    }
}

?>
