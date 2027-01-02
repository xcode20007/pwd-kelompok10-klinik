<?php
session_start();
require_once "../cek-login.php";
require_once "../koneksi.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$errors = array();

$sql = "SELECT id_layanan, nama_layanan, harga FROM layanan WHERE id_layanan = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($hasil);
mysqli_stmt_close($stmt);

if (!$data) {
    mysqli_close($koneksi);
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama_layanan = isset($_POST["nama_layanan"]) ? trim($_POST["nama_layanan"]) : "";
    $harga        = isset($_POST["harga"]) ? trim($_POST["harga"]) : "";

    if (empty($nama_layanan)) {
        $errors[] = "Nama layanan tidak boleh kosong.";
    }
    if ($harga === "") {
        $errors[] = "Harga tidak boleh kosong.";
    } elseif (!is_numeric($harga)) {
        $errors[] = "Harga harus berupa angka.";
    } elseif ((float) $harga <= 0) {
        $errors[] = "Harga harus lebih dari 0.";
    }

    if (empty($errors)) {
        $sql_update = "UPDATE layanan SET nama_layanan = ?, harga = ? WHERE id_layanan = ?";
        $stmt_update = mysqli_prepare($koneksi, $sql_update);

        if ($stmt_update) {
            $harga_num = (float) $harga;
            mysqli_stmt_bind_param($stmt_update, "sdi", $nama_layanan, $harga_num, $id);

            if (mysqli_stmt_execute($stmt_update)) {
                mysqli_stmt_close($stmt_update);
                mysqli_close($koneksi);
                header("Location: index.php?status=diubah");
                exit;
            } else {
                $errors[] = "Gagal memperbarui: " . mysqli_stmt_error($stmt_update);
            }
            mysqli_stmt_close($stmt_update);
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Layanan Klinik</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        h1 { color: black; text-align: center; margin-top: 50px; margin-bottom: 20px; font-size: 24px; }
        .container {
            max-width: 400px;
            margin: 0 auto 60px auto;
            padding: 24px;
            border: 1px solid lightgray;
        }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            margin-top: 4px;
        }
        button {
            margin-top: 16px;
            padding: 8px 20px;
            background: #0f766e;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }
        .kembali { margin-left: 10px; }
        .gagal { background: mistyrose; border-left: 5px solid red; padding: 10px; margin-bottom: 12px; }
    </style>
</head>
<body>
    <h1>Edit Layanan Klinik</h1>

    <div class="container">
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
            <input type="text" id="nama_layanan" name="nama_layanan" maxlength="100"
                   value="<?php echo htmlspecialchars($data['nama_layanan']); ?>" required>

            <label for="harga">Harga</label>
            <input type="number" id="harga" name="harga" min="1" step="0.01"
                   value="<?php echo htmlspecialchars($data['harga']); ?>" required>

            <br>
            <button type="submit">Update Data</button>
            <a href="index.php" class="kembali">Kembali</a>
        </form>
    </div>

    <script>
        function validasiForm() {
            var nama = document.getElementById("nama_layanan").value.trim();
            var harga = document.getElementById("harga").value;

            if (nama === "") {
                alert("Nama layanan tidak boleh kosong!");
                return false;
            }
            if (harga === "") {
                alert("Harga tidak boleh kosong!");
                return false;
            }
            if (parseFloat(harga) <= 0) {
                alert("Harga harus lebih dari 0!");
                return false;
            }
            return true;
        }
    </script>
</body>
</html>