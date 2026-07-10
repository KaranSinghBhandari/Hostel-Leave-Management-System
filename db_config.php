<?php
// Database configuration
define('DB_HOST', getenv('MYSQL_HOST') ?: 'localhost');
define('DB_USER', getenv('MYSQL_USER') ?: 'root');
define('DB_PASS', getenv('MYSQL_PASSWORD') ?: '');
define('DB_NAME', getenv('MYSQL_DATABASE') ?: 'hostel_management');

// Create connection
$conn = null;
$db_error = null;

try {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if (!$conn) {
        $db_error = "Database connection failed. Using demo mode.";
    }
} catch (Exception $e) {
    $db_error = "Database connection failed. Using demo mode.";
    $conn = null;
}

// Helper function to check if database is available
function isDatabaseAvailable() {
    global $conn;
    return $conn !== null && mysqli_ping($conn);
}

// Helper function to redirect with message
function redirectWithMessage($url, $message) {
    echo "<script>
        alert('$message');
        window.location.href = '$url';
    </script>";
    exit;
}
?>
