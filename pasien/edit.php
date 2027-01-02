
<?php
require_once "../koneksi.php";

$id = (int) ($_GET["id"] ?? $_POST["id"] ?? 0);
$errors = array();

if ($id <= 0) {
    die("ID pasien tidak valid.");
}

// Fitur Untuk Mengambil Data Pasien
$sql = "SELECT * FROM pasien WHERE id_pasien = ?";
$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    die("Query gagal dijalankan.");
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);

if (!$hasil || mysqli_num_rows($hasil) == 0) {
    die("Data pasien tidak ditemukan.");
}

$data = mysqli_fetch_assoc($hasil);
mysqli_stmt_close($stmt);

// Fitur Untuk Update Data
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $alamat = trim($_POST["alamat"] ?? "");
    $no_hp = trim($_POST["no_hp"] ?? "");

    if (empty($nama)) {
        $errors[] = "Nama pasien tidak boleh kosong.";
    }

    if (strlen($nama) > 100) {
        $errors[] = "Nama pasien maksimal 100 karakter.";
    }

    if (strlen($no_hp) > 20) {
        $errors[] = "Nomor HP maksimal 20 karakter.";
    }

    if (empty($errors)) {

        $sql = "UPDATE pasien
                SET nama = ?, alamat = ?, no_hp = ?
                WHERE id_pasien = ?";

        $stmt = mysqli_prepare($koneksi, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "sssi",
                $nama,
                $alamat,
                $no_hp,
                $id
            );

            if (mysqli_stmt_execute($stmt)) {

                mysqli_stmt_close($stmt);
                mysqli_close($koneksi);

                header("Location: index.php?status=edit_sukses");
                exit;

            } else {
                $errors[] = "Data pasien gagal diperbarui.";
            }

            mysqli_stmt_close($stmt);

        } else {
            $errors[] = "Query gagal dijalankan.";
        }
    }

    // Mempertahankan input jika validasi gagal
    $data["nama"] = $nama;
    $data["alamat"] = $alamat;
    $data["no_hp"] = $no_hp;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pasien</title>
    <link rel="stylesheet" href="/pwd-kelompok10-klinik/css/style.css?v=2">
</head>
<body class="halaman-pasien">

    <h1>Edit Data Pasien</h1>

    <?php foreach ($errors as $err) { ?>
        <p><?php echo htmlspecialchars($err); ?></p>
    <?php } ?>

    <form method="post">

        <input type="hidden" name="id"
            value="<?php echo (int) $data["id_pasien"]; ?>">

        <label>Nama Pasien</label><br>
        <input type="text"
            name="nama"
            value="<?php echo htmlspecialchars($data["nama"]); ?>"
            maxlength="100"
            required>
        <br><br>

        <label>Alamat</label><br>
        <textarea name="alamat"><?php echo htmlspecialchars($data["alamat"] ?? ""); ?></textarea>
        <br><br>

        <label>No. HP</label><br>
        <input type="tel"
            name="no_hp"
            value="<?php echo htmlspecialchars($data["no_hp"] ?? ""); ?>"
            maxlength="20">
        <br><br>

        <button type="submit">Simpan Perubahan</button>
        <a href="index.php">Kembali</a>

    </form>

</body>
</html>
