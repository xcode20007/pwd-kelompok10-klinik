<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION["user_id"])) {
    header("Location: data.php");
    exit;
}

$galat = isset($_SESSION["login_error"]) ? $_SESSION["login_error"] : "";
unset($_SESSION["login_error"]);

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js" defer></script>
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>
    <?php if ($status === "logout") { ?>
        <p class="sukses">Anda berhasil logout.</p>
    <?php } elseif ($status === "harus_login") { ?>
        <p class="gagal">Silakan login terlebih dahulu.</p>
    <?php } ?>

    <?php if ($galat !== "") { ?>
        <p class="gagal"><?php echo htmlspecialchars($galat); ?></p>
    <?php } ?>

    <form action="proses_login.php" method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br>

        <button type="submit">Login</button>
    </form>
</body>
</html>