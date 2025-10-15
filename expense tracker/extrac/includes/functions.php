<?php
/**
 * Format currency amount
 * 
 * @param float $amount
 * @return string
 */
function format_currency($amount) {
    return '₹' . number_format($amount, 2);
}

/**
 * Format date
 * 
 * @param string $date
 * @param string $format
 * @return string
 */
function format_date($date, $format = 'd M Y') {
    return date($format, strtotime($date));
}

/**
 * Redirect to a URL
 * 
 * @param string $url
 * @return void
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Set a flash message
 * 
 * @param string $message
 * @param string $type
 * @return void
 */
function set_flash_message($message, $type = 'success') {
    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type
    ];
}

/**
 * Display flash message if exists
 * 
 * @return void
 */
function display_flash_message() {
    if (isset($_SESSION['flash'])) {
        $message = $_SESSION['flash']['message'];
        $type = $_SESSION['flash']['type'];
        
        echo "<div class='alert alert-$type alert-dismissible fade show' role='alert'>";
        echo htmlspecialchars($message);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
        echo '</div>';
        
        // Clear the message
        unset($_SESSION['flash']);
    }
}

/**
 * Check if user is logged in
 * 
 * @return bool
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Require user to be logged in
 * 
 * @return void
 */
function require_login() {
    if (!is_logged_in()) {
        set_flash_message('Please log in to access this page', 'danger');
        redirect('login.php');
    }
}

/**
 * Get current URL
 * 
 * @return string
 */
function current_url() {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
    return $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}

/**
 * Generate CSRF token
 * 
 * @return string
 */
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 * 
 * @param string $token
 * @return bool
 */
function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Get current month in YYYY-MM format
 * 
 * @return string
 */
function current_month() {
    return date('Y-m');
}

/**
 * Get previous month in YYYY-MM format
 * 
 * @return string
 */
function previous_month() {
    return date('Y-m', strtotime('-1 month'));
}

/**
 * Get next month in YYYY-MM format
 * 
 * @return string
 */
function next_month() {
    return date('Y-m', strtotime('+1 month'));
}
?>
