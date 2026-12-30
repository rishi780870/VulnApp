<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'vulnapp');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if (!$conn) {
    die("<div style='color:red;padding:20px;'>DB Connection Failed: " . mysqli_connect_error() . "<br>Make sure XAMPP MySQL is running and you ran setup.sql</div>");
}
mysqli_set_charset($conn, 'utf8mb4');

// SIEM Logger
function siem_log($conn, $level, $event_type, $message, $payload = '') {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    $url = $_SERVER['REQUEST_URI'] ?? '';
    $username = isset($_SESSION['username']) ? $_SESSION['username'] : 'anonymous';
    
    $ip = mysqli_real_escape_string($conn, $ip);
    $ua = mysqli_real_escape_string($conn, substr($ua, 0, 500));
    $url = mysqli_real_escape_string($conn, substr($url, 0, 500));
    $username = mysqli_real_escape_string($conn, $username);
    $level = mysqli_real_escape_string($conn, $level);
    $event_type = mysqli_real_escape_string($conn, $event_type);
    $message = mysqli_real_escape_string($conn, substr($message, 0, 1000));
    $payload = mysqli_real_escape_string($conn, substr($payload, 0, 1000));
    
    mysqli_query($conn, "INSERT INTO siem_logs (level, event_type, message, ip, user_agent, username, payload, url) 
                         VALUES ('$level','$event_type','$message','$ip','$ua','$username','$payload','$url')");
}
?>
