<?php
require_once 'config.php';

// Cek session
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: dashboard.php");
    exit();
}

// Cek apakah data ada
$check_query = "SELECT id FROM petugas WHERE id = $id";
$check_result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($check_result) == 0) {
    header("Location: dashboard.php");
    exit();
}

// Hapus data
$delete_query = "DELETE FROM petugas WHERE id = $id";

if (mysqli_query($conn, $delete_query)) {
    header("Location: dashboard.php?success=deleted");
} else {
    header("Location: dashboard.php?error=delete_failed");
}

exit();
?>
