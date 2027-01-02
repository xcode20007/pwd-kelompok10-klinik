<?php
require_once "../cek-login.php";
require_once "../koneksi.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id_layanan'] ?? 0);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama_layanan = trim($_POST['nama_layanan']);
    $harga        = (float) $_POST['harga'];

    $query_update = "UPDATE layanan SET nama_layanan = ?, harga = ? WHERE id_layanan = ?";
    $stmt_update = mysqli_prepare($koneksi, $query_update);
    mysqli_stmt_bind_param($stmt_update, "sdi", $nama_layanan, $harga, $id);

    if (mysqli_stmt_execute($stmt_update)) {
        mysqli_stmt_close($stmt_update);
        header("Location: index.php?status=diubah");
        exit;
    } else {
        die("Gagal memperbarui data: " . mysqli_stmt_error($stmt_update));
    }
}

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
        h2 { color: black; }
        button { padding: 8px 20px; background: #0f766e; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Edit Layanan Klinik</h2>
    <form action="" method="POST" onsubmit="return validasiEdit();">
        <input type="hidden" name="id_layanan" value="<?= (int) $data['id_layanan']; ?>">

        <label>Nama Layanan</label><br>
        <input type="text" name="nama_layanan"
            value="<?= htmlspecialchars($data['nama_layanan']); ?>"
            maxlength="100" required>
        <br><br>

        <label>Harga</label><br>
        <input type="number" name="harga" value="<?= (float) $data['harga']; ?>" min="1" step="0.01" required>
        <br><br>

        <button type="submit" name="update">Update Data</button>
        <br><br>
        <a href="index.php">Kembali</a>
    </form>
    <script>
    function validasiEdit() {
        var nama = document.querySelector('input[name="nama_layanan"]').value.trim();
        var harga = document.querySelector('input[name="harga"]').value;

        if (nama === "") {
            alert("Nama layanan tidak boleh kosong!");
            return false;
        }
        if (harga === "" || parseFloat(harga) <= 0) {
            alert("Harga harus lebih dari 0!");
            return false;
        }
        return true;
    }
</script>
</body>
</html>