<?php
session_start();
require_once ("../cek-login.php");
require_once ("../koneksi.php");

$status = isset($_GET["status"]) ? $_GET["status"] : "";

$sql = "SELECT id_layanan, nama_layanan, harga FROM layanan ORDER BY id_layanan DESC";
$hasil = mysqli_query($koneksi, $sql);
$jumlah = mysqli_num_rows($hasil);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Layanan Klinik</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        .navbar {
            background: #0f766e;
            padding: 14px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar-left { display: flex; align-items: center; gap: 18px; }
        .navbar a { color: white; text-decoration: none; font-weight: bold; }
        .navbar a:hover { text-decoration: underline; }
        .btn-logout {
            background: white;
            color: black !important;
            padding: 4px 10px;
            border: 1px solid lightgray;
            font-size: 13px;
            font-weight: normal !important;
        }
        .container { max-width: 800px; margin: 30px auto; padding: 0 20px; text-align: center; }
        h1 { color: black; }
        .header-kiri { text-align: left; }
        .btn-tambah {
            display: inline-block;
            background: #0f766e;
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            margin-bottom: 12px;
            font-weight: bold;
        }
        table { border-collapse: collapse; margin: 16px auto; width: 100%; }
        th, td { border: 1px solid gray; padding: 8px 12px; text-align: center; }
        th { background: #0f766e; color: white; }
        .sukses { background: honeydew; border-left: 5px solid green; padding: 10px; text-align: left; }
        .gagal { background: mistyrose; border-left: 5px solid red; padding: 10px; text-align: left; }
        form.inline { display: inline; }
        .total { text-align: right; }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-left">
            <a href="../index.php">Klinik</a>
            <a href="../index.php">Dashboard</a>
            <a href="../pasien/index.php">Data Pasien</a>
            <a href="index.php">Data Layanan</a>
            <a href="../transaksi.php">Transaksi</a>
        </div>
        <a href="../logout.php" class="btn-logout">Logout</a>
    </div>

    <div class="container">
        <h1>Data Layanan Klinik</h1>
        <div class="header-kiri">
            <p>Halo, <strong><?php echo htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Admin'); ?></strong></p>
            <a href="tambah.php" class="btn-tambah">Tambah Layanan</a>
        </div>

        <?php if ($status === "sukses") { ?>
            <p class="sukses">Data layanan berhasil disimpan.</p>
        <?php } elseif ($status === "diubah") { ?>
            <p class="sukses">Data layanan berhasil diperbarui.</p>
        <?php } elseif ($status === "terhapus") { ?>
            <p class="sukses">Data layanan berhasil dihapus.</p>
        <?php } elseif ($status === "gagal_hapus") { ?>
            <p class="gagal">Data layanan gagal dihapus karena sedang digunakan di data transaksi.</p>
        <?php } ?>

        <table border="1">
            <tr>
                <th>No</th>
                <th>Nama Layanan</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
            <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($baris["nama_layanan"]); ?></td>
                    <td>Rp <?php echo number_format($baris["harga"], 0, ',', '.'); ?></td>
                    <td>
                        <a href="edit.php?id=<?= (int) $baris["id_layanan"]; ?>">Edit</a>
                        <form class="inline" action="hapus.php" method="post"
                              onsubmit="return confirm('Yakin ingin menghapus layanan ini?');">
                            <input type="hidden" name="id_layanan" value="<?php echo (int) $baris["id_layanan"]; ?>">
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </table>
        <p class="total">Total data: <?php echo $jumlah; ?></p>
    </div>

    <?php
    mysqli_free_result($hasil);
    mysqli_close($koneksi);
    ?>
</body>
</html>