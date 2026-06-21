<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "pengaduan_masyarakat";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function check_role($allowed_roles)
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../auth/login.php");
        exit();
    }
    if (isset($_SESSION['role']) && !in_array($_SESSION['role'], $allowed_roles)) {
        die("Akses Ditolak: Anda tidak memiliki izin untuk mengakses halaman ini.");
    }
}
