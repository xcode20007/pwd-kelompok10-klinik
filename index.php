<?php



require_once "cek-login.php";
require_once "koneksi.php";

// Mengambil satu angka dari query, atau null jika query gagal.
function ambilAngka($koneksi, $query)
{
    $hasil = mysqli_query($koneksi, $query);

    if (!$hasil) {
        return null;
    }

    $baris = mysqli_fetch_row($hasil);
    return $baris[0];
}

function formatAngka($angka)
{
    return $angka === null ? "-" : number_format((float) $angka, 0, ",", ".");
}

$jumlahPasien     = ambilAngka($koneksi, "SELECT COUNT(*) FROM pasien");
$jumlahLayanan    = ambilAngka($koneksi, "SELECT COUNT(*) FROM layanan");
$jumlahTransaksi  = ambilAngka($koneksi, "SELECT COUNT(*) FROM transaksi");
$totalPendapatan  = ambilAngka($koneksi, "SELECT COALESCE(SUM(total), 0) FROM transaksi");

$transaksiTerbaru = mysqli_query(
    $koneksi,
    "SELECT t.id_transaksi, t.tanggal, t.total, p.nama
     FROM transaksi t
     LEFT JOIN pasien p ON p.id_pasien = t.id_pasien
     ORDER BY t.tanggal DESC, t.id_transaksi DESC
     LIMIT 5"
);

$namaUser = isset($_SESSION["nama_lengkap"]) ? $_SESSION["nama_lengkap"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js" defer></script>
    <title>Dashboard - Klinik</title>
</head>
<body>
    <header class="navbar">
        <strong>Klinik</strong>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="pasien/index.php">Pasien</a>
            <a href="layanan/index.php">Layanan</a>
            <a href="transaksi.php">Transaksi</a>
        </nav>
        <form action="logout.php" method="post">
            <button type="submit">Logout</button>
        </form>
    </header>

    <main class="container">
        <h1>Dashboard</h1>
        <?php if ($namaUser !== "") { ?>
            <p>Selamat datang, <?php echo htmlspecialchars($namaUser); ?>.</p>
        <?php } ?>

        <section class="ringkasan">
            <div class="kartu">
                <span>Pasien</span>
                <strong><?php echo formatAngka($jumlahPasien); ?></strong>
            </div>
            <div class="kartu">
                <span>Layanan</span>
                <strong><?php echo formatAngka($jumlahLayanan); ?></strong>
            </div>
            <div class="kartu">
                <span>Transaksi</span>
                <strong><?php echo formatAngka($jumlahTransaksi); ?></strong>
            </div>
            <div class="kartu">
                <span>Total pendapatan</span>
                <strong>Rp <?php echo formatAngka($totalPendapatan); ?></strong>
            </div>
        </section>

        <h2>Transaksi terbaru</h2>
        <?php if (!$transaksiTerbaru) { ?>
            <p class="gagal">Data transaksi gagal dimuat.</p>
        <?php } elseif (mysqli_num_rows($transaksiTerbaru) === 0) { ?>
            <p>Belum ada transaksi.</p>
        <?php } else { ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Pasien</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($baris = mysqli_fetch_assoc($transaksiTerbaru)) { ?>
                        <tr>
                            <td><?php echo (int) $baris["id_transaksi"]; ?></td>
                            <td><?php echo date("d/m/Y H:i", strtotime($baris["tanggal"])); ?></td>
                            <td><?php echo htmlspecialchars($baris["nama"] ?? "-"); ?></td>
                            <td>Rp <?php echo formatAngka($baris["total"]); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } ?>
    </main>
</body>
</html>
