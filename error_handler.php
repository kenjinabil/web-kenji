<?php
function log_error($error) {
    $log_file = __DIR__ . '/error_log.txt';
    $timestamp = date('Y-m-d H:i:s');
    $message = "[$timestamp] $error\n";
    file_put_contents($log_file, $message, FILE_APPEND | LOCK_EX);
}

function handle_exception($exception) {
    log_error("Exception: " . $exception->getMessage() . " in " . $exception->getFile() . " on line " . $exception->getLine());
    
    if (!headers_sent()) {
        header('HTTP/1.1 500 Internal Server Error');
    }
    
    if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'admin') {
        // Show detailed error for admin
        echo "<div class='alert alert-danger'>Error: " . htmlspecialchars($exception->getMessage()) . "</div>";
    } else {
        // Generic error for users
        echo "<div class='alert alert-danger'>Terjadi kesalahan sistem. Silakan coba lagi nanti.</div>";
    }
}

set_exception_handler('handle_exception');

// Custom error handler for PHP errors
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    throw new ErrorException($errstr, 0, $errno, $errfile, $errline);
});
?>