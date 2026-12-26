<?php
require_once __DIR__ . '/config.php';
ini_set('display_errors', '0');
date_default_timezone_set("Asia/Kolkata");
if (session_status() === PHP_SESSION_NONE && !headers_sent()) session_start();

// Folder ke hisaab se login check
$path = strtolower(str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME']));
$role = $_SESSION['role'] ?? '';
if ((strpos($path, '/admin/') !== false && $role !== 'admin') ||
    ((strpos($path, '/vehicle/') !== false || strpos($path, '/staff_page/') !== false) && $role === '')) {
    if (!headers_sent()) header('Location: ' . BASE . '/login.php');
    else echo "<script>location='" . BASE . "/login.php'</script>";
    exit;
}

// Input se quote/tag characters hata do (SQL injection aur XSS se bachav)
$clean = function (&$v, $k) {
    if (stripos((string)$k, 'password') === false) $v = str_replace(["'", '"', '\\', '<', '>'], '', $v);
};
array_walk_recursive($_GET, $clean);
array_walk_recursive($_POST, $clean);

$conn = db_connect();
mysqli_query($conn, "SET time_zone = '+05:30'");
?>
