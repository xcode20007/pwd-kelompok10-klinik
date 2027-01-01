<?php
require_once "../cek-login.php";
require_once "../koneksi.php";

if (!isset($koneksi) || !$koneksi) {
    die("Koneksi database gagal. Periksa file koneksi.php.");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = (int) $_POST['id_layanan'];

$query = "DELETE FROM layanan WHERE id_layanan = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: index.php?status=terhapus");
    exit;
} else {
    mysqli_stmt_close($stmt);
    header("Location: index.php?status=gagal_hapus");
    exit;
}