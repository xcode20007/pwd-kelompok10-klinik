<?php
if (empty($errors)) {
    require_once "../koneksi.php";

    $sql = "INSERT INTO pasien (id, nama, no_hp, alamat)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param(
            $stmt, "sssss", $id, $nama, $no_hp, $alamat
        );

        if (mysqli_stmt_execute($stmt)) {
            $berhasil = true;
        } else {
            $pesan_db = mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    } else {
        $pesan_db = mysqli_error($koneksi);
    }

    mysqli_close($koneksi);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <headear>
        <h1>Data Pasien</h1>
        <a href="index.php">Kembali</a>
        

       <form method="post">

            <input type= "text" name="nama" placeholder="Nama Pasien">
            <br><br>
            <input type="text" name="alamat" placeholder="Alamat">
            <br><br>    
            <input type="text" name="no_hp" placeholder="No. HP">
            <br><br>
            <button type="submit">Simpan</button>
        </form>

</body>
</html>