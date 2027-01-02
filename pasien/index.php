
<?php
require_once "../koneksi.php";

$sql = "SELECT * FROM pasien ORDER BY id_pasien DESC";
$hasil = mysqli_query($koneksi, $sql);

if (!$hasil) {
    die("Query gagal: " . htmlspecialchars(mysqli_error($koneksi)));
}

$jumlah = mysqli_num_rows($hasil);
$status = $_GET["status"] ?? "";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pasien</title>
    <link rel="stylesheet" href="/pwd-kelompok10-klinik/css/style.css?v=2">
</head>
<body class="halaman-pasien">

    <h1>Data Pasien</h1>

    <?php if ($status === "sukses") { ?>
        <p>Data pasien berhasil ditambahkan.</p>
    <?php } elseif ($status === "edit_sukses") { ?>
        <p>Data pasien berhasil diperbarui.</p>
    <?php } elseif ($status === "hapus_sukses") { ?>
        <p>Data pasien berhasil dihapus.</p>
    <?php } elseif ($status === "hapus_ditolak") { ?>
        <p>Pasien tidak ditemukan atau memiliki riwayat transaksi.</p>
    <?php } elseif ($status === "hapus_gagal") { ?>
        <p>Data pasien gagal dihapus.</p>
    <?php } elseif ($status === "id_salah") { ?>
        <p>ID pasien tidak valid.</p>
    <?php } ?>

    <p>Jumlah Pasien: <?php echo $jumlah; ?></p>

    <a href="tambah.php">Tambah Data Pasien</a>
    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pasien</th>
                <th>Alamat</th>
                <th>No. HP</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $no = 1;

            while ($baris = mysqli_fetch_assoc($hasil)) {
            ?>
                <tr>
                    <td><?php echo $no++; ?></td>

                    <td>
                        <?php echo htmlspecialchars($baris["nama"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($baris["alamat"] ?? ""); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($baris["no_hp"] ?? ""); ?>
                    </td>

                    <td>
                        <a href="edit.php?id=<?php echo (int) $baris["id_pasien"]; ?>">
                            Edit
                        </a>

                        <form action="hapus.php" method="post"
                            style="display:inline;"
                            onsubmit="return confirm('Yakin ingin menghapus data ini?');">

                            <input type="hidden" name="id"
                                value="<?php echo (int) $baris["id_pasien"]; ?>">

                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <?php mysqli_free_result($hasil); ?>

</body>
</html>
