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
<h1>TAMBAH LAYANAN</h1>

<form action="" method="post">
    <label for="nama_layanan">Nama Layanan</label>
    <input type="text" id="nama_layanan" name="nama_layanan" maxlength="100" required>

    <label for="harga">Harga</label>
    <input type="number" id="harga" name="harga" min="1" step="0.01" required>
    <br>
    <button type="submit">Simpan</button><br>
    <a href="index.php">Kembali</a>
</form>
</body>
</html>