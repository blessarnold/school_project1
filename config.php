// File: config.php
// Database Configuration and Site Constants

<?php
// ============================================
// DATABASE CONFIGURATION
// ============================================
define('DB_HOST', 'localhost');        // Your database host
define('DB_USER', 'root');             // Your database user
define('DB_PASS', '');                 // Your database password
define('DB_NAME', 'st_lawrence_school'); // Database name

// ============================================
// SITE CONFIGURATION
// ============================================
define('SITE_URL', 'http://localhost/st-lawrence-school/');
define('SITE_NAME', 'St. Lawrence S.S');
define('SITE_DOMAIN', 'stlawrence.edu.ug');

// ============================================
// PATHS
// ============================================
define('ROOT_PATH', __DIR__ . '/');
define('INCLUDES_PATH', ROOT_PATH . 'components/');
define('UPLOADS_PATH', ROOT_PATH . 'uploads/');
define('ADMIN_PATH', ROOT_PATH . 'admin/');

// ============================================
// SECURITY SETTINGS
// ============================================
define('SESSION_TIMEOUT', 3600);       // 1 hour
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_ATTEMPT_TIMEOUT', 900);  // 15 minutes
define('HASH_ALGORITHM', 'bcrypt');
define('PASSWORD_COST', 10);

// ============================================
// UPLOAD CONFIGURATION
// ============================================
define('MAX_FILE_SIZE', 5242880);      // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp']);
define('ALLOWED_IMAGE_EXTENSIONS', ['jpg', 'jpeg', 'png', 'webp']);
define('ALLOWED_DOCUMENT_TYPES', ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document']);
define('ALLOWED_DOCUMENT_EXTENSIONS', ['pdf', 'doc', 'docx']);

// ============================================
// EMAIL CONFIGURATION
// ============================================
define('MAIL_FROM', 'noreply@stlawrence.edu.ug');
define('MAIL_FROM_NAME', 'St. Lawrence S.S');
define('SMTP_HOST', 'smtp.gmail.com');     // Configure based on your email provider
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
define('SMTP_SECURE', 'tls');

// ============================================
// PAGINATION
// ============================================
define('NEWS_PER_PAGE', 10);
define('EVENTS_PER_PAGE', 10);
define('GALLERY_PER_PAGE', 12);
define('STAFF_PER_PAGE', 20);

// ============================================
// DATE FORMAT
// ============================================
define('DATE_FORMAT', 'F j, Y');
define('DATETIME_FORMAT', 'F j, Y g:i A');
define('TIME_ZONE', 'Africa/Kampala');

// ============================================
// DATABASE CONNECTION
// ============================================
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        throw new Exception("Database Connection Failed: " . $conn->connect_error);
    }
    
    // Set charset to UTF8
    $conn->set_charset("utf8mb4");
    
} catch (Exception $e) {
    // Log error and show user-friendly message
    error_log("Database Error: " . $e->getMessage());
    die("<div style='background-color: #f8d7da; color: #721c24; padding: 15px; margin: 20px; border-radius: 4px;'>
        <h3>Database Connection Error</h3>
        <p>We're currently experiencing technical difficulties. Please try again later.</p>
    </div>");
}

// ============================================
// ERROR REPORTING
// ============================================
// Set to 0 in production
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', ROOT_PATH . 'logs/error.log');
error_reporting(E_ALL);

// ============================================
// SESSION CONFIGURATION
// ============================================
ini_set('session.gc_maxlifetime', SESSION_TIMEOUT);
session_set_cookie_params([
    'lifetime' => SESSION_TIMEOUT,
    'path' => '/',
    'domain' => SITE_DOMAIN,
    'secure' => false,  // Set to true on production with HTTPS
    'httponly' => true,
    'samesite' => 'Lax'
]);

// ============================================
// HELPER FUNCTIONS
// ============================================

/**
 * Sanitize user input
 * @param string $input
 * @return string
 */
function sanitize($input) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8'));
}

/**
 * Validate email
 * @param string $email
 * @return bool
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate URL
 * @param string $url
 * @return bool
 */
function validate_url($url) {
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

/**
 * Generate CSRF token
 * @return string
 */
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 * @param string $token
 * @return bool
 */
function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Escape output for HTML
 * @param string $text
 * @return string
 */
function esc_html($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * Escape output for HTML attributes
 * @param string $text
 * @return string
 */
function esc_attr($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * Create directory if not exists
 * @param string $path
 * @return bool
 */
function create_directory($path) {
    if (!is_dir($path)) {
        return mkdir($path, 0755, true);
    }
    return true;
}

/**
 * Get file extension
 * @param string $filename
 * @return string
 */
function get_file_extension($filename) {
    return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
}

/**
 * Generate secure random string
 * @param int $length
 * @return string
 */
function generate_random_string($length = 32) {
    return bin2hex(random_bytes($length / 2));
}

/**
 * Hash password using bcrypt
 * @param string $password
 * @return string
 */
function hash_password($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => PASSWORD_COST]);
}

/**
 * Verify password against hash
 * @param string $password
 * @param string $hash
 * @return bool
 */
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Format date for display
 * @param string $date
 * @return string
 */
function format_date($date) {
    return date(DATE_FORMAT, strtotime($date));
}

/**
 * Format datetime for display
 * @param string $datetime
 * @return string
 */
function format_datetime($datetime) {
    return date(DATETIME_FORMAT, strtotime($datetime));
}

/**
 * Get human readable time difference
 * @param string $datetime
 * @return string
 */
function time_ago($datetime) {
    $time = strtotime($datetime);
    $current_time = time();
    $difference = $current_time - $time;
    
    if ($difference < 60) {
        return 'Just now';
    } elseif ($difference < 3600) {
        $minutes = floor($difference / 60);
        return $minutes . ' minute' . ($minutes > 1 ? 's' : '') . ' ago';
    } elseif ($difference < 86400) {
        $hours = floor($difference / 3600);
        return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
    } elseif ($difference < 604800) {
        $days = floor($difference / 86400);
        return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
    } else {
        return format_date($datetime);
    }
}

/**
 * Truncate text
 * @param string $text
 * @param int $length
 * @param string $suffix
 * @return string
 */
function truncate_text($text, $length = 100, $suffix = '...') {
    if (strlen($text) > $length) {
        return substr($text, 0, $length) . $suffix;
    }
    return $text;
}

/**
 * Generate URL slug
 * @param string $text
 * @return string
 */
function generate_slug($text) {
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim($text, '-');
    return $text;
}

/**
 * Redirect user
 * @param string $url
 * @param int $code
 * @return void
 */
function redirect($url, $code = 302) {
    header("Location: " . $url, true, $code);
    exit;
}

/**
 * Check if user is logged in
 * @return bool
 */
function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check if user is admin
 * @return bool
 */
function is_admin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Require authentication
 * @return void
 */
function require_login() {
    if (!is_logged_in()) {
        redirect(SITE_URL . 'api/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    }
}

/**
 * Require admin privileges
 * @return void
 */
function require_admin() {
    require_login();
    if (!is_admin()) {
        http_response_code(403);
        die('Access Denied');
    }
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>
