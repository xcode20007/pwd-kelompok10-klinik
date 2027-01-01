<?php
require_once "../cek-login.php";
require_once "../koneksi.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$query = "SELECT * FROM layanan WHERE id_layanan = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    die("Data layanan tidak ditemukan.");
}

$data = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Layanan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h2 { color: navy; }
        button { padding: 8px 20px; background: navy; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Edit Data Layanan</h2>
    <form action="" method="POST">
        <input type="hidden" name="id_layanan" value="<?= (int) $data['id_layanan']; ?>">

        <label>Nama Layanan</label><br>
        <input type="text" name="nama_layanan"
            value="<?= htmlspecialchars($data['nama_layanan']); ?>"
            maxlength="100" required>
        <br><br>

        <label>Harga (Rp)</label><br>
        <input type="number" name="harga" value="<?= (float) $data['harga']; ?>" min="1" step="0.01" required>
        <br><br>

        <button type="submit" name="update">Update Data</button>
        <a href="index.php">Kembali</a>
    </form>
</body>
</html>