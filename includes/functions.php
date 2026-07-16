<?php
/**
 * Helper functions for the Intern Management System
 */

// Get database connection
function getDB() {
    try {
        require_once __DIR__ . '/../config/database.php';
        $database = new Database();
        return $database->getConnection();
    } catch (Exception $e) {
        error_log("Database connection failed: " . $e->getMessage());
        return null;
    }
}

/**
 * Sanitize input data
 */
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Generate a random string
 */
function generateRandomString($length = 32) {
    try {
        return bin2hex(random_bytes($length));
    } catch (Exception $e) {
        // Fallback to a less secure method
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, strlen($characters) - 1)];
        }
        return $randomString;
    }
}

/**
 * Format date for display
 */
function formatDate($date, $format = 'Y-m-d H:i:s') {
    if (!$date) return '-';
    try {
        return date($format, strtotime($date));
    } catch (Exception $e) {
        return $date;
    }
}

/**
 * Format time for display
 */
function formatTime($time) {
    if (!$time) return '-';
    try {
        return date('h:i A', strtotime($time));
    } catch (Exception $e) {
        return $time;
    }
}

/**
 * Format duration in minutes to human readable
 */
function formatDuration($minutes) {
    if (!$minutes) return '0h 0m';
    $hours = floor($minutes / 60);
    $mins = floor($minutes % 60);
    return sprintf('%dh %dm', $hours, $mins);
}

/**
 * Calculate age from date of birth
 */
function calculateAge($dob) {
    if (!$dob) return '-';
    try {
        $birthDate = new DateTime($dob);
        $today = new DateTime('today');
        $age = $birthDate->diff($today)->y;
        return $age;
    } catch (Exception $e) {
        return '-';
    }
}

/**
 * Get user full name
 */
function getFullName($firstName, $lastName) {
    return ucfirst($firstName) . ' ' . ucfirst($lastName);
}

/**
 * Generate a unique filename for uploaded files
 */
function generateUniqueFilename($originalName) {
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    return time() . '_' . generateRandomString(8) . '.' . $extension;
}

/**
 * Upload file
 */
function uploadFile($file, $targetDir, $allowedTypes = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx']) {
    $errors = [];
    $maxFileSize = 5 * 1024 * 1024; // 5MB
    
    // Check if file was uploaded without errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'File upload error: ' . $file['error'];
        return ['success' => false, 'errors' => $errors];
    }
    
    // Check file size
    if ($file['size'] > $maxFileSize) {
        $errors[] = 'File size exceeds limit (5MB)';
    }
    
    // Check file type
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $allowedTypes)) {
        $errors[] = 'File type not allowed. Allowed types: ' . implode(', ', $allowedTypes);
    }
    
    if (!empty($errors)) {
        return ['success' => false, 'errors' => $errors];
    }
    
    // Ensure target directory exists
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    
    // Generate unique filename
    $filename = generateUniqueFilename($file['name']);
    $targetPath = $targetDir . '/' . $filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['success' => true, 'filename' => $filename, 'path' => $targetPath];
    } else {
        $errors[] = 'Failed to move uploaded file';
        return ['success' => false, 'errors' => $errors];
    }
}

/**
 * Delete a file
 */
function deleteFile($path) {
    if (file_exists($path)) {
        return unlink($path);
    }
    return true;
}

/**
 * Send email
 */
function sendEmail($to, $subject, $message, $from = null) {
    $headers = [];
    
    if ($from) {
        $headers[] = "From: " . $from;
    } else {
        $headers[] = "From: noreply@interntrack.com";
    }
    
    $headers[] = "MIME-Version: 1.0";
    $headers[] = "Content-Type: text/html; charset=UTF-8";
    $headers[] = "X-Mailer: PHP/" . phpversion();
    
    return mail($to, $subject, $message, implode("\r\n", $headers));
}

/**
 * Send verification email
 */
function sendVerificationEmail($email, $firstName, $token) {
    $subject = "Verify Your Email - InternTrack";
    $verificationLink = "http://" . $_SERVER['HTTP_HOST'] . "/verify.php?token=" . $token;
    
    $message = "
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #DC2626; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
            .content { padding: 30px; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 0 0 8px 8px; }
            .button { 
                display: inline-block; 
                padding: 12px 30px; 
                background: #DC2626; 
                color: white; 
                text-decoration: none; 
                border-radius: 6px;
                font-weight: 600;
            }
            .button:hover { background: #991B1B; }
            .footer { margin-top: 20px; font-size: 12px; color: #6b7280; text-align: center; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>InternTrack</h1>
            </div>
            <div class='content'>
                <h2>Hello {$firstName}!</h2>
                <p>Thank you for registering with InternTrack. Please verify your email address by clicking the button below:</p>
                <p style='text-align: center; margin: 30px 0;'>
                    <a href='{$verificationLink}' class='button'>Verify Email</a>
                </p>
                <p>If the button doesn't work, copy and paste this link into your browser:</p>
                <p style='word-break: break-all;'><a href='{$verificationLink}'>{$verificationLink}</a></p>
                <p>If you did not create an account, you can ignore this email.</p>
            </div>
            <div class='footer'>
                <p>&copy; " . date('Y') . " InternTrack. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    return sendEmail($email, $subject, $message);
}

/**
 * Send password reset email
 */
function sendPasswordResetEmail($email, $firstName, $token) {
    $subject = "Password Reset - InternTrack";
    $resetLink = "http://" . $_SERVER['HTTP_HOST'] . "/reset-password.php?token=" . $token;
    
    $message = "
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #DC2626; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
            .content { padding: 30px; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 0 0 8px 8px; }
            .button { 
                display: inline-block; 
                padding: 12px 30px; 
                background: #DC2626; 
                color: white; 
                text-decoration: none; 
                border-radius: 6px;
                font-weight: 600;
            }
            .button:hover { background: #991B1B; }
            .footer { margin-top: 20px; font-size: 12px; color: #6b7280; text-align: center; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>InternTrack</h1>
            </div>
            <div class='content'>
                <h2>Hello {$firstName}!</h2>
                <p>We received a request to reset your password. Click the button below to set a new password:</p>
                <p style='text-align: center; margin: 30px 0;'>
                    <a href='{$resetLink}' class='button'>Reset Password</a>
                </p>
                <p>If the button doesn't work, copy and paste this link into your browser:</p>
                <p style='word-break: break-all;'><a href='{$resetLink}'>{$resetLink}</a></p>
                <p>If you did not request this, you can ignore this email.</p>
                <p>This link will expire in 1 hour.</p>
            </div>
            <div class='footer'>
                <p>&copy; " . date('Y') . " InternTrack. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    return sendEmail($email, $subject, $message);
}

/**
 * Send notification email
 */
function sendNotificationEmail($email, $firstName, $subject, $messageContent) {
    $subject = $subject . " - InternTrack";
    
    $message = "
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #DC2626; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
            .content { padding: 30px; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 0 0 8px 8px; }
            .footer { margin-top: 20px; font-size: 12px; color: #6b7280; text-align: center; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>InternTrack</h1>
            </div>
            <div class='content'>
                <h2>Hello {$firstName}!</h2>
                <p>{$messageContent}</p>
            </div>
            <div class='footer'>
                <p>&copy; " . date('Y') . " InternTrack. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    return sendEmail($email, $subject, $message);
}

/**
 * Get user role name
 */
function getRoleName($role) {
    $roles = [
        'intern' => 'Intern',
        'supervisor' => 'Supervisor',
        'admin' => 'Administrator'
    ];
    return $roles[$role] ?? ucfirst($role);
}

/**
 * Get user role badge class
 */
function getRoleBadgeClass($role) {
    $classes = [
        'intern' => 'badge-primary',
        'supervisor' => 'badge-success',
        'admin' => 'badge-danger'
    ];
    return $classes[$role] ?? 'badge-secondary';
}

/**
 * Check if user has permission
 */
function hasPermission($userRole, $requiredRole) {
    $roles = ['intern' => 1, 'supervisor' => 2, 'admin' => 3];
    return isset($roles[$userRole]) && isset($roles[$requiredRole]) && 
           $roles[$userRole] >= $roles[$requiredRole];
}

/**
 * Generate CSV from data
 */
function generateCSV($data, $headers) {
    $output = fopen('php://temp', 'w');
    
    // Add UTF-8 BOM
    fwrite($output, "\xEF\xBB\xBF");
    
    // Add headers
    fputcsv($output, $headers);
    
    // Add data rows
    foreach ($data as $row) {
        fputcsv($output, $row);
    }
    
    rewind($output);
    return stream_get_contents($output);
}

/**
 * Generate Excel/CSV download
 */
function downloadCSV($data, $headers, $filename) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
    
    $output = fopen('php://output', 'w');
    fwrite($output, "\xEF\xBB\xBF"); // UTF-8 BOM
    fputcsv($output, $headers);
    
    foreach ($data as $row) {
        fputcsv($output, $row);
    }
    
    fclose($output);
    exit();
}

/**
 * Log activity
 */
function logActivity($userId, $action, $entity, $entityId, $details = null) {
    $db = getDB();
    if (!$db) return false;
    
    try {
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;
        
        $stmt = $db->prepare("
            INSERT INTO audit_logs (user_id, action, entity, entity_id, details, ip_address, user_agent)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$userId, $action, $entity, $entityId, $details, $ipAddress, $userAgent]);
        
        return true;
    } catch (PDOException $e) {
        // Log error but continue
        error_log("Log activity failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Get system setting
 */
function getSystemSetting($key) {
    $db = getDB();
    if (!$db) return null;
    
    try {
        $stmt = $db->prepare("SELECT setting_value FROM system_settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetch();
        return $result ? $result['setting_value'] : null;
    } catch (PDOException $e) {
        error_log("Get system setting failed: " . $e->getMessage());
        return null;
    }
}

/**
 * Update system setting
 */
function updateSystemSetting($key, $value) {
    $db = getDB();
    if (!$db) return false;
    
    try {
        $stmt = $db->prepare("
            INSERT INTO system_settings (setting_key, setting_value, updated_at) 
            VALUES (?, ?, NOW()) 
            ON DUPLICATE KEY UPDATE setting_value = ?, updated_at = NOW()
        ");
        $stmt->execute([$key, $value, $value]);
        return true;
    } catch (PDOException $e) {
        error_log("Update system setting failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Get file extension from base64 string
 */
function getFileExtensionFromBase64($base64) {
    if (preg_match('/^data:image\/(\w+);base64,/', $base64, $matches)) {
        return $matches[1];
    }
    return 'png';
}

/**
 * Decode base64 image and save
 */
function saveBase64Image($base64, $targetDir, $prefix = '') {
    $extension = getFileExtensionFromBase64($base64);
    $filename = $prefix . '_' . time() . '.' . $extension;
    $targetPath = $targetDir . '/' . $filename;
    
    $data = explode(',', $base64);
    $imageData = base64_decode($data[1]);
    
    if (file_put_contents($targetPath, $imageData)) {
        return $filename;
    }
    
    return false;
}

/**
 * Truncate text with ellipsis
 */
function truncateText($text, $length = 100) {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . '...';
}

/**
 * Get time ago string
 */
function timeAgo($timestamp) {
    $time = strtotime($timestamp);
    $diff = time() - $time;
    
    if ($diff < 60) {
        return $diff . ' seconds ago';
    } elseif ($diff < 3600) {
        return floor($diff / 60) . ' minutes ago';
    } elseif ($diff < 86400) {
        return floor($diff / 3600) . ' hours ago';
    } elseif ($diff < 604800) {
        return floor($diff / 86400) . ' days ago';
    } elseif ($diff < 2592000) {
        return floor($diff / 604800) . ' weeks ago';
    } elseif ($diff < 31536000) {
        return floor($diff / 2592000) . ' months ago';
    } else {
        return floor($diff / 31536000) . ' years ago';
    }
}

/**
 * Validate date range
 */
function validateDateRange($startDate, $endDate) {
    $start = strtotime($startDate);
    $end = strtotime($endDate);
    
    if ($start === false || $end === false) {
        return ['valid' => false, 'message' => 'Invalid date format'];
    }
    
    if ($start > $end) {
        return ['valid' => false, 'message' => 'Start date must be before end date'];
    }
    
    return ['valid' => true];
}

/**
 * Calculate working days between two dates
 */
function workingDays($startDate, $endDate) {
    $start = new DateTime($startDate);
    $end = new DateTime($endDate);
    $end->modify('+1 day');
    
    $interval = new DateInterval('P1D');
    $period = new DatePeriod($start, $interval, $end);
    
    $workingDays = 0;
    foreach ($period as $date) {
        $dayOfWeek = $date->format('N');
        if ($dayOfWeek < 6) { // 1-5 are weekdays
            $workingDays++;
        }
    }
    
    return $workingDays;
}

/**
 * Get current user IP
 */
function getUserIP() {
    $ip = $_SERVER['REMOTE_ADDR'];
    
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    
    return $ip;
}

/**
 * Check if request is AJAX
 */
function isAjaxRequest() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Redirect with message
 */
function redirectWithMessage($url, $message, $type = 'success') {
    $_SESSION[$type] = $message;
    header('Location: ' . $url);
    exit();
}

/**
 * Generate password hash
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

/**
 * Verify password
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Generate random password
 */
function generateRandomPassword($length = 12) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()';
    return substr(str_shuffle($chars), 0, $length);
}

/**
 * Get user avatar initials
 */
function getUserInitials($firstName, $lastName) {
    return strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1));
}

/**
 * Get status color
 */
function getStatusColor($status) {
    $colors = [
        'pending' => '#F59E0B',
        'active' => '#16A34A',
        'inactive' => '#6B7280',
        'approved' => '#16A34A',
        'rejected' => '#DC2626',
        'clocked_in' => '#16A34A',
        'on_break' => '#F59E0B',
        'clocked_out' => '#6B7280'
    ];
    return $colors[$status] ?? '#6B7280';
}

/**
 * Format currency
 */
function formatCurrency($amount, $currency = 'USD') {
    $symbols = [
        'USD' => '$',
        'EUR' => '€',
        'GBP' => '£',
        'NGN' => '₦'
    ];
    $symbol = $symbols[$currency] ?? '$';
    return $symbol . number_format($amount, 2);
}

/**
 * Array to object
 */
function arrayToObject($array) {
    return json_decode(json_encode($array), false);
}

/**
 * Object to array
 */
function objectToArray($object) {
    return json_decode(json_encode($object), true);
}

/**
 * Get file size human readable
 */
function fileSizeHuman($bytes) {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $i = 0;
    while ($bytes >= 1024 && $i < count($units) - 1) {
        $bytes /= 1024;
        $i++;
    }
    return round($bytes, 2) . ' ' . $units[$i];
}

/**
 * Check if email is valid
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Get browser info
 */
function getBrowserInfo() {
    $userAgent = $_SERVER['HTTP_USER_AGENT'];
    $browser = 'Unknown';
    $platform = 'Unknown';
    
    // Detect browser
    if (strpos($userAgent, 'Edge') !== false) {
        $browser = 'Microsoft Edge';
    } elseif (strpos($userAgent, 'Chrome') !== false) {
        $browser = 'Google Chrome';
    } elseif (strpos($userAgent, 'Firefox') !== false) {
        $browser = 'Mozilla Firefox';
    } elseif (strpos($userAgent, 'Safari') !== false) {
        $browser = 'Apple Safari';
    } elseif (strpos($userAgent, 'Opera') !== false) {
        $browser = 'Opera';
    }
    
    // Detect platform
    if (strpos($userAgent, 'Windows') !== false) {
        $platform = 'Windows';
    } elseif (strpos($userAgent, 'Macintosh') !== false) {
        $platform = 'macOS';
    } elseif (strpos($userAgent, 'Linux') !== false) {
        $platform = 'Linux';
    } elseif (strpos($userAgent, 'Android') !== false) {
        $platform = 'Android';
    } elseif (strpos($userAgent, 'iPhone') !== false || strpos($userAgent, 'iPad') !== false) {
        $platform = 'iOS';
    }
    
    return ['browser' => $browser, 'platform' => $platform];
}

/**
 * Debug function
 */
function debug($data) {
    echo '<pre>';
    print_r($data);
    echo '</pre>';
}

/**
 * Log to file
 */
function logToFile($message, $file = 'debug.log') {
    $logDir = __DIR__ . '/../logs/';
    if (!file_exists($logDir)) {
        mkdir($logDir, 0777, true);
    }
    $logFile = $logDir . $file;
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$timestamp] $message\n", FILE_APPEND);
}