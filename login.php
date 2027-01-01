<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$galat = isset($_SESSION["login_error"]) ? $_SESSION["login_error"] : "";
$usernameLama = isset($_SESSION["login_username"]) ? $_SESSION["login_username"] : "";
unset($_SESSION["login_error"], $_SESSION["login_username"]);

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js" defer></script>
    <title>Login - Klinik</title>
</head>
<body class="halaman-login">
    <main class="kotak-login">
        <h1>Klinik</h1>
        <p>Silakan login untuk melanjutkan.</p>

        <?php if ($galat !== "") { ?>
            <p class="gagal" role="alert"><?php echo htmlspecialchars($galat); ?></p>
        <?php } elseif ($status === "logout") { ?>
            <p class="sukses">Anda berhasil logout.</p>
        <?php } elseif ($status === "harus_login") { ?>
            <p class="gagal">Anda harus login terlebih dahulu.</p>
        <?php } ?>

        <form action="proses-login.php" method="post">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($usernameLama); ?>" autocomplete="username" required autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required>

            <button type="submit">Login</button>
        </form>
    </main>
</body>
</html>
