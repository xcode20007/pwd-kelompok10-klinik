<?php
require_once "../koneksi.php";

$sql = "SELECT * FROM pasien ORDER BY id_pasien DESC";
$hasil = mysqli_query($koneksi, $sql);

if (!$hasil) {
    die("Query gagal: " . htmlspecialchars(mysqli_error($koneksi)));
}

$jumlah = mysqli_num_rows($hasil);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pasien</title>
</head>
<body>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Pasien</th>
            <th>Alamat</th>
            <th>No. HP</th>
            <th>Aksi</th>
        </tr>

        <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>

        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($baris['nama']); ?></td>
            <td><?php echo htmlspecialchars($baris['alamat']); ?></td>
            <td><?php echo htmlspecialchars($baris['no_hp']); ?></td>
            <td>
                <a href="edit.php?id=<?php echo (int) $baris['id_pasien']; ?>">Edit</a>

                <form class="inline" action="hapus.php" method="post"
                    onsubmit="return confirm('Yakin ingin menghapus data ini?');">

                    <input type="hidden" name="id"
                        value="<?php echo (int) $baris['id_pasien']; ?>"

                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>

        <?php } ?>
    </table>

    <?php mysqli_free_result($hasil); ?>

</body>
</html>