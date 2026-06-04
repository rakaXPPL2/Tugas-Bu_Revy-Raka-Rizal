<?php
// Koneksi Database
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'task_management';

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");

// Session Start
session_start();

// Function untuk check login
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Function untuk redirect
function redirect($url) {
    header("Location: " . $url);
    exit();
}

// Function untuk get user data
function getUserData($user_id) {
    global $conn;
    $query = "SELECT * FROM users WHERE id = $user_id";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

// Function untuk format tanggal
function formatDate($date) {
    return date('d M Y', strtotime($date));
}

// Function untuk format waktu
function formatTime($time) {
    return date('H:i', strtotime($time));
}
?>
