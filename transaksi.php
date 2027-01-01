<?php
require_once "koneksi.php";
$pasien = mysqli_query($koneksi,
"SELECT id_pasien, nama FROM pasien ORDER BY nama ASC");
$layanan = mysqli_query($koneksi,
"SELECT id_layanan, nama_layanan, harga FROM layanan ORDER BY nama_layanan ASC");
$riwayat = mysqli_query($koneksi,
"SELECT t.id_transaksi, t.tanggal, t.keluhan, t.obat, t.total,
p.nama AS nama_pasien, u.nama AS nama_petugas
FROM transaksi t
JOIN pasien p ON p.id_pasien = t.id_pasien
JOIN user u ON u.id_user = t.id_user
ORDER BY t.tanggal DESC, t.id_transaksi DESC");
if (!$pasien || !$layanan || !$riwayat) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Transaksi - Klinik</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="navbar">
    <strong>Klinik</strong>
    <nav>
        <a href="index.php">Dashboard</a>
        <a href="pasien/index.php">Pasien</a>
        <a href="layanan/index.php">Layanan</a>
        <a href="transaksi.php">Transaksi</a>
    </nav>
    <form action="logout.php" method="post">
        <button type="submit">Logout</button>
    </form>
    </header>
    <main class="container">
<h1>Transaksi Klinik</h1>
<p>Halaman transaksi berhasil dibuka.</p>
</main>
</body>
</html>