<?php
require_once "../cek-login.php";
require_once "../koneksi.php";

$errors = array();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama_layanan = isset($_POST["nama_layanan"]) ? trim($_POST["nama_layanan"]) : "";
    $harga        = isset($_POST["harga"]) ? trim($_POST["harga"]) : "";

    if (empty($nama_layanan)) {
        $errors[] = "Nama layanan tidak boleh kosong.";
    }
    if ($harga === "" || !is_numeric($harga) || (float)$harga <= 0) {
        $errors[] = "Harga harus berupa angka dan lebih dari 0.";
    }

    if (empty($errors)) {
        $sql = "INSERT INTO layanan (nama_layanan, harga) VALUES (?, ?)";
        $stmt = mysqli_prepare($koneksi, $sql);

        if ($stmt) {
            $harga_num = (float) $harga;
            mysqli_stmt_bind_param($stmt, "sd", $nama_layanan, $harga_num);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                mysqli_close($koneksi);
                header("Location: index.php?status=sukses");
                exit;
            } else {
                $errors[] = "Gagal menyimpan: " . mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        } else {
            $errors[] = mysqli_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Layanan Klinik</title>
<style>
    body { font-family: Arial, sans-serif; margin: 40px; }
    h1 { color: black; }
    label { display: block; margin-top: 12px; font-weight: bold; }
    input[type="text"], input[type="number"] { width: 320px; padding: 6px; }
    button { margin-top: 16px; padding: 8px 20px; background: #0f766e; color: white; border: none; cursor: pointer; }
    .gagal { background: mistyrose; border-left: 5px solid red; padding: 10px; width: 320px; }
</style>
</head>
<body>
<h1>Tambah Layanan Klinik</h1>
<?php if (!empty($errors)) { ?>
    <div class="gagal">
        <ul>
            <?php foreach ($errors as $pesan) { ?>
                <li><?php echo htmlspecialchars($pesan); ?></li>
            <?php } ?>
        </ul>
    </div>
<?php } ?>

<form action="" method="post" onsubmit="return validasiForm();">
    <label for="nama_layanan">Nama Layanan</label>
    <input type="text" id="nama_layanan" name="nama_layanan" maxlength="100" required>

    <label for="harga">Harga</label>
    <input type="number" id="harga" name="harga" min="1" step="0.01" required>
    <br>
    <button type="submit">Simpan</button>
    <a href="index.php">Kembali</a>
</form>
<script>
    function validasiForm() {
        var nama = document.getElementById("nama_layanan").value.trim();
        var harga = document.getElementById("harga").value;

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