<?php
session_start();
require_once ("/cek-login.php");
require_once ("/koneksi.php");

$status = isset($_GET["status"]) ? $_GET["status"] : "";

$sql = "SELECT id, nama_item, jenis, harga, stok FROM item ORDER BY id DESC";
$hasil = mysqli_query($koneksi, $sql);
$jumlah = mysqli_num_rows($hasil);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Layanan Klinik</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: navy; }
        table { border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid gray; padding: 6px 12px; text-align: left; }
        th { background: navy; color: white; }
        .sukses { background: honeydew; border-left: 5px solid green; padding: 10px; }
        .gagal { background: mistyrose; border-left: 5px solid red; padding: 10px; }
        form.inline { display: inline; }
    </style>
</head>
<body>
    <h1>Data Layanan Klinik</h1>
    <p>Halo, <strong><?php echo htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Admin'); ?></strong></p>
    <a href="tambah.php">Tambah Layanan</a> 

    <?php if ($status === "sukses") { ?>
        <p class="sukses">Data layanan berhasil disimpan.</p>
    <?php } elseif ($status === "diubah") { ?>
        <p class="sukses">Data layanan berhasil diperbarui.</p>
    <?php } elseif ($status === "terhapus") { ?>
        <p class="sukses">Data layanan berhasil dihapus.</p>
    <?php } ?>

    <table border="1">
        <tr>
            <th>No</th>
            <th>Nama Layanan dan Obat</th>
            <th>Jenis</th>
            <th>Harga</th>
            <th>Stok</th>
        </tr>
        <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($baris["nama_item"]); ?></td>
                <td><?php echo htmlspecialchars($baris["jenis"]); ?></td>
                <td>Rp <?php echo number_format($baris["harga"], 0, ',', '.'); ?></td>
                <td><?php echo (int) $baris["stok"]; ?></td>
                <td>
                    <a href="edit.php?id=<?= (int) $baris["id"]; ?>">Edit</a>
                    <form class="inline" action="hapus.php" method="post"
                          onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                        <input type="hidden" name="id" value="<?php echo (int) $baris["id"]; ?>">
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
<?php
mysqli_free_result($hasil);
mysqli_close($koneksi);
?>
</body>
</html>