<?php
session_start();
include __DIR__ . '/../config/koneksi.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// cek admin
$sql = "SELECT * FROM admins WHERE username = ? AND password = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Query error: " . $conn->error);
}

$stmt->bind_param("ss", $username, $password);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $_SESSION['login'] = true;

    // 🔥 FIX: langsung ke dashboard
    header("Location: dashboard.php");
    exit();

} else {

    $_SESSION['error'] = "Login gagal!";
    header("Location: login.php");
    exit();
}
?>