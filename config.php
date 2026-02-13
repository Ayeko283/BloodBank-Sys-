<?php
/**
 * Blood Bank System Configuration File
 * Contains all system-wide settings and constants
 */

// ============================================
// DATABASE CONFIGURATION
// ============================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'blood_bank_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ============================================
// APPLICATION CONFIGURATION
// ============================================

define('APP_NAME', 'Blood Bank System');
define('APP_VERSION', '2.0.0');
define('APP_URL', 'http://localhost/blood-bank-system');
define('APP_ROOT', dirname(__FILE__));

// ============================================
// PATH CONFIGURATION
// ============================================

define('BASE_PATH', dirname(__FILE__));
define('INCLUDES_PATH', BASE_PATH . '/includes');
define('CLASSES_PATH', BASE_PATH . '/classes');
define('UPLOAD_PATH', BASE_PATH . '/uploads');

// ============================================
// URL CONFIGURATION
// ============================================

define('BASE_URL', 'http://localhost/blood-bank-system');
define('ASSETS_URL', BASE_URL . '/assets');
define('UPLOADS_URL', BASE_URL . '/uploads');

// ============================================
// SESSION CONFIGURATION
// ============================================

define('SESSION_NAME', 'bloodbank_session');
define('SESSION_TIMEOUT', 1800); // 30 minutes in seconds
define('SESSION_SECURE', false); // Set to true for HTTPS only
define('SESSION_HTTP_ONLY', true);
define('SESSION_REGENERATE_ID', true);

// ============================================
// SECURITY CONFIGURATION
// ============================================

define('PASSWORD_MIN_LENGTH', 6);
define('PASSWORD_MAX_LENGTH', 20);
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_TIMEOUT', 900); // 15 minutes in seconds
define('CSRF_PROTECTION', true);
define('XSS_PROTECTION', true);

// ============================================
// BLOOD BANK CONFIGURATION
// ============================================

// Donation intervals (days)
define('DONATION_INTERVAL_WHOLE_BLOOD', 56);
define('DONATION_INTERVAL_PLASMA', 28);
define('DONATION_INTERVAL_PLATELETS', 7);

// Expiry days by component
define('EXPIRY_WHOLE_BLOOD', 35);
define('EXPIRY_RBC', 42);
define('EXPIRY_PLASMA', 365);
define('EXPIRY_PLATELETS', 5);
define('EXPIRY_CRYOPRECIPITATE', 365);

// Blood groups
define('BLOOD_GROUPS', serialize(array('A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-')));

// Blood components
define('BLOOD_COMPONENTS', serialize(array('Whole Blood', 'RBC', 'Plasma', 'Platelets', 'Cryoprecipitate')));

// Urgency levels
define('URGENCY_LEVELS', serialize(array('normal', 'urgent', 'emergency')));

// Donation types
define('DONATION_TYPES', serialize(array('Whole Blood', 'Plasma', 'Platelets', 'RBC')));

// ============================================
// DISPLAY CONFIGURATION
// ============================================

define('TIMEZONE', 'America/New_York');
define('DATE_FORMAT', 'M d, Y');
define('DATETIME_FORMAT', 'M d, Y h:i A');
define('TIME_FORMAT', 'h:i A');
define('ITEMS_PER_PAGE', 20);
define('MAX_RECENT_ITEMS', 10);

// ============================================
// FILE UPLOAD CONFIGURATION
// ============================================

define('MAX_FILE_SIZE', 5242880); // 5MB in bytes
define('ALLOWED_EXTENSIONS', serialize(array('jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx')));
define('ALLOWED_MIME_TYPES', serialize(array(
    'image/jpeg', 'image/png', 'image/gif', 
    'application/pdf', 'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
)));

// ============================================
// EMAIL CONFIGURATION
// ============================================

define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'your-email@gmail.com');
define('MAIL_PASSWORD', 'your-password');
define('MAIL_ENCRYPTION', 'tls');
define('MAIL_FROM_ADDRESS', 'noreply@bloodbank.org');
define('MAIL_FROM_NAME', 'Blood Bank System');

// ============================================
// API CONFIGURATION
// ============================================

define('API_ENABLED', true);
define('API_KEY', 'your-api-key-here');
define('API_TIMEOUT', 30); // seconds

// ============================================
// BACKUP CONFIGURATION
// ============================================

define('BACKUP_PATH', BASE_PATH . '/backups');
define('BACKUP_RETENTION_DAYS', 30);
define('AUTO_BACKUP', true);
define('BACKUP_FREQUENCY', 'daily'); // daily, weekly, monthly

// ============================================
// LOGGING CONFIGURATION
// ============================================

define('LOG_PATH', BASE_PATH . '/logs');
define('LOG_LEVEL', 'DEBUG'); // DEBUG, INFO, WARNING, ERROR
define('LOG_MAX_FILES', 30); // Number of log files to keep
define('ENABLE_AUDIT_LOG', true);

// ============================================
// MAINTENANCE MODE
// ============================================

define('MAINTENANCE_MODE', false);
define('MAINTENANCE_MESSAGE', 'System is under maintenance. Please check back later.');
define('ALLOWED_IPS', serialize(array('127.0.0.1', '::1'))); // IPs allowed during maintenance

// ============================================
// DEBUG CONFIGURATION
// ============================================

define('DEBUG_MODE', true);
define('DISPLAY_ERRORS', true);
define('LOG_ERRORS', true);
define('ERROR_REPORTING_LEVEL', E_ALL);

// ============================================
// CURRENCY CONFIGURATION
// ============================================

define('CURRENCY_SYMBOL', '$');
define('CURRENCY_CODE', 'USD');
define('COST_PER_UNIT', 200); // Estimated cost per blood unit
define('PROCESSING_FEE', 50); // Processing fee per unit

// ============================================
// PAGINATION CONFIGURATION
// ============================================

define('PAGINATION_LIMIT', 20);
define('PAGINATION_MAX_PAGES', 10);

// ============================================
// CACHE CONFIGURATION
// ============================================

define('CACHE_ENABLED', false);
define('CACHE_PATH', BASE_PATH . '/cache');
define('CACHE_TIME', 3600); // 1 hour in seconds

// ============================================
// DEFAULT USER ROLES
// ============================================

define('ROLES', serialize(array(
    'admin' => 'Administrator',
    'staff' => 'Staff',
    'donor' => 'Donor',
    'hospital' => 'Hospital'
)));

// ============================================
// STATUS CODES
// ============================================

define('STATUS_ACTIVE', 'active');
define('STATUS_INACTIVE', 'inactive');
define('STATUS_PENDING', 'pending');
define('STATUS_SUSPENDED', 'suspended');

// ============================================
// REQUEST STATUS
// ============================================

define('REQUEST_PENDING', 'pending');
define('REQUEST_APPROVED', 'approved');
define('REQUEST_REJECTED', 'rejected');
define('REQUEST_COMPLETED', 'completed');

// ============================================
// INVENTORY STATUS
// ============================================

define('INVENTORY_AVAILABLE', 'available');
define('INVENTORY_RESERVED', 'reserved');
define('INVENTORY_QUARANTINE', 'quarantine');
define('INVENTORY_TRANSFUSED', 'transfused');
define('INVENTORY_DISCARDED', 'discarded');

// ============================================
// APPOINTMENT STATUS
// ============================================

define('APPOINTMENT_SCHEDULED', 'scheduled');
define('APPOINTMENT_COMPLETED', 'completed');
define('APPOINTMENT_CANCELLED', 'cancelled');
define('APPOINTMENT_NO_SHOW', 'no-show');

// ============================================
// REGIONAL SETTINGS
// ============================================

define('DEFAULT_TIMEZONE', 'America/New_York');
define('DEFAULT_LANGUAGE', 'en');
define('DATE_TIMEZONE', 'America/New_York');

// ============================================
// FEATURE FLAGS
// ============================================

define('ENABLE_REGISTRATION', true);
define('ENABLE_DONOR_PORTAL', true);
define('ENABLE_HOSPITAL_PORTAL', true);
define('ENABLE_STAFF_PORTAL', true);
define('ENABLE_ADMIN_PORTAL', true);
define('ENABLE_API', true);
define('ENABLE_REPORTS', true);
define('ENABLE_ANALYTICS', true);

// ============================================
// ERROR HANDLING
// ============================================

// Custom error handler
function customErrorHandler($errno, $errstr, $errfile, $errline) {
    if (!(error_reporting() & $errno)) {
        return false;
    }
    
    $message = "Error [$errno] $errstr in $errfile on line $errline";
    
    if (LOG_ERRORS) {
        error_log($message);
    }
    
    if (DEBUG_MODE) {
        echo "<pre style='background: #fee2e2; color: #991b1b; padding: 15px; margin: 15px; border-radius: 8px; border-left: 4px solid #dc3545;'>";
        echo "<strong>Error:</strong> $errstr<br>";
        echo "<strong>File:</strong> $errfile<br>";
        echo "<strong>Line:</strong> $errline<br>";
        echo "</pre>";
    }
    
    return true;
}

// Set error handler
if (DEBUG_MODE) {
    error_reporting(ERROR_REPORTING_LEVEL);
    ini_set('display_errors', DISPLAY_ERRORS ? '1' : '0');
    set_error_handler("customErrorHandler");
}

// ============================================
// SESSION HANDLER
// ============================================

function initSession() {
    if (session_status() == PHP_SESSION_NONE) {
        session_name(SESSION_NAME);
        session_start();
        
        // Regenerate session ID if enabled
        if (SESSION_REGENERATE_ID && !isset($_SESSION['last_regeneration'])) {
            session_regenerate_id(true);
            $_SESSION['last_regeneration'] = time();
        }
        
        // Check session timeout
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
            session_unset();
            session_destroy();
            session_start();
        }
        
        $_SESSION['last_activity'] = time();
    }
}

// ============================================
// CSRF PROTECTION
// ============================================

if (CSRF_PROTECTION && session_status() == PHP_SESSION_NONE) {
    session_start();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}

function generateCsrfToken() {
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken($token) {
    return CSRF_PROTECTION ? hash_equals($_SESSION['csrf_token'], $token) : true;
}

// ============================================
// DATABASE CONNECTION
// ============================================

function getDBConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET
        );
        
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        if (DEBUG_MODE) {
            die("Database Connection Failed: " . $e->getMessage());
        } else {
            error_log("Database Connection Failed: " . $e->getMessage());
            die("Database connection failed. Please try again later.");
        }
    }
}

// ============================================
// MAINTENANCE MODE CHECK
// ============================================

function checkMaintenanceMode() {
    if (MAINTENANCE_MODE) {
        $allowed_ips = unserialize(ALLOWED_IPS);
        $user_ip = $_SERVER['REMOTE_ADDR'];
        
        if (!in_array($user_ip, $allowed_ips)) {
            http_response_code(503);
            die(MAINTENANCE_MESSAGE);
        }
    }
}

// ============================================
// AUTO LOADER FOR CLASSES
// ============================================

spl_autoload_register(function ($class_name) {
    $file = CLASSES_PATH . '/' . $class_name . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// ============================================
// INITIALIZATION
// ============================================

// Set timezone
date_default_timezone_set(DEFAULT_TIMEZONE);

// Check maintenance mode
checkMaintenanceMode();

// Initialize session
initSession();

// Create required directories if they don't exist
$directories = array(BACKUP_PATH, LOG_PATH, CACHE_PATH, UPLOAD_PATH);
foreach ($directories as $dir) {
    if (!file_exists($dir)) {
        mkdir($dir, 0755, true);
    }
}

// ============================================
// VERSION INFORMATION
// ============================================

define('VERSION', array(
    'major' => 2,
    'minor' => 0,
    'patch' => 0,
    'release' => 'stable',
    'build' => '2024.01'
));

// ============================================
// ENVIRONMENT
// ============================================

if (!defined('ENVIRONMENT')) {
    define('ENVIRONMENT', 'development'); // development, staging, production
}

// ============================================
// RETURN CONNECTION FOR BACKWARD COMPATIBILITY
// ============================================

$pdo = getDBConnection();
?>