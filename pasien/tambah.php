<?php
require_once "../koneksi.php";

$errors = array();

$nama = "";
$alamat = "";
$no_hp = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Mengambil data dari form
    $nama = trim($_POST["nama"] ?? "");
    $alamat = trim($_POST["alamat"] ?? "");
    $no_hp = trim($_POST["no_hp"] ?? "");

    // Validasi nama pasien
    if ($nama === "") {
        $errors[] = "Nama pasien tidak boleh kosong.";
    }

    if (strlen($nama) > 100) {
        $errors[] = "Nama pasien maksimal 100 karakter.";
    }

    // Validasi nomor HP
    if (strlen($no_hp) > 20) {
        $errors[] = "Nomor HP maksimal 20 karakter.";
    }

    // Proses menyimpan data
    if (empty($errors)) {

        $sql = "INSERT INTO pasien (nama, alamat, no_hp)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($koneksi, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "sss",
                $nama,
                $alamat,
                $no_hp
            );

            if (mysqli_stmt_execute($stmt)) {

                mysqli_stmt_close($stmt);

                header("Location: index.php?status=sukses");
                exit;

            } else {

                $errors[] = "Data pasien gagal disimpan.";

                mysqli_stmt_close($stmt);
            }

        } else {

            $errors[] = "Terjadi kesalahan saat memproses data.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Pasien</title>

    <link rel="stylesheet" href="/pwd-kelompok10-klinik/css/style.css?v=2">
</head>

<body class="halaman-pasien">

    <h1>Tambah Data Pasien</h1>

    <a href="index.php">Kembali</a>

    <!-- Menampilkan pesan kesalahan -->
    <?php if (!empty($errors)) { ?>

        <div>
            <?php foreach ($errors as $err) { ?>
                <p>
                    <?php
                    echo htmlspecialchars(
                        $err,
                        ENT_QUOTES,
                        "UTF-8"
                    );
                    ?>
                </p>
            <?php } ?>
        </div>

    <?php } ?>

    <!-- Form tambah pasien -->
    <form method="POST" action="">

        <label>Nama Pasien</label>
        <br>

        <input
            type="text"
            name="nama"
            value="<?php
                echo htmlspecialchars(
                    $nama,
                    ENT_QUOTES,
                    "UTF-8"
                );
            ?>"
            maxlength="100"
            required
        >

        <br><br>

        <label>Alamat</label>
        <br>

        <textarea name="alamat"><?php
            echo htmlspecialchars(
                $alamat,
                ENT_QUOTES,
                "UTF-8"
            );
        ?></textarea>

        <br><br>

        <label>No. HP</label>
        <br>

        <input
            type="tel"
            name="no_hp"
            value="<?php
                echo htmlspecialchars(
                    $no_hp,
                    ENT_QUOTES,
                    "UTF-8"
                );
            ?>"
            maxlength="20"
        >

        <br><br>

        <button type="submit">Simpan</button>

    </form>

</body>
</html>