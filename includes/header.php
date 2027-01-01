<?php

$base  = $base  ?? '';
$judul = $judul ?? 'Klinik Sehat';
$menu  = $menu  ?? '';

function aktif($nama, $menu)
{
    return $nama === $menu ? 'aktif' : '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($judul) ?> - Klinik Sehat</title>
    <link rel="stylesheet" href="<?= $base ?>css/style.css">
</head>
<body>

<header class="navbar">
    <div class="navbar-isi">
        <a class="brand" href="<?= $base ?>index.php">Klinik Sehat</a>
        <button class="nav-toggle" id="navToggle" type="button" aria-label="Buka menu">&#9776;</button>
        <nav class="menu" id="menu">
            <a class="<?= aktif('dashboard', $menu) ?>" href="<?= $base ?>index.php">Dashboard</a>
            <a class="<?= aktif('pasien', $menu) ?>" href="<?= $base ?>pasien/index.php">Pasien</a>
            <a class="<?= aktif('layanan', $menu) ?>" href="<?= $base ?>layanan/index.php">Layanan</a>
            <a class="<?= aktif('transaksi', $menu) ?>" href="<?= $base ?>transaksi.php">Transaksi</a>
            <a class="<?= aktif('riwayat', $menu) ?>" href="<?= $base ?>detail-transaksi.php">Riwayat</a>
            <span class="menu-user"><?= htmlspecialchars($_SESSION['nama'] ?? '') ?></span>
            <a class="menu-logout" href="<?= $base ?>logout.php" data-confirm="Yakin ingin keluar?">Logout</a>
        </nav>
    </div>
</header>

<main class="kontainer">
<?php
// Pesan sekali tampil, contoh: $_SESSION['pesan'] = ['sukses', 'Data pasien ditambahkan'];
if (!empty($_SESSION['pesan'])) {
    [$tipe, $teks] = $_SESSION['pesan'];
    echo '<div class="alert alert-' . htmlspecialchars($tipe) . '">' . htmlspecialchars($teks) . '</div>';
    unset($_SESSION['pesan']);
}
?>
