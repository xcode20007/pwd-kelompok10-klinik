
<?php
require_once "../koneksi.php";

// Hapus hanya boleh menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = (int) ($_POST["id"] ?? 0);

if ($id <= 0) {
    header("Location: index.php?status=id_salah");
    exit;
}

// Mencegah penghapusan pasien yang memiliki transaksi
$sql = "DELETE FROM pasien
        WHERE id_pasien = ?
        AND NOT EXISTS (
            SELECT 1
            FROM transaksi
            WHERE transaksi.id_pasien = pasien.id_pasien
        )";

$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    header("Location: index.php?status=hapus_gagal");
    exit;
}

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $status = "hapus_sukses";
    } else {
        $status = "hapus_ditolak";
    }

} else {
    $status = "hapus_gagal";
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);

header("Location: index.php?status=" . $status);
exit;
?>
