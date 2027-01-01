<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

$username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
$password = isset($_POST["password"]) ? $_POST["password"] : "";

$user = null;

if ($username !== "" && $password !== "") {
    $query = "SELECT id_user, username, password, nama FROM user WHERE username = ?";
    $stmt = mysqli_prepare($koneksi, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
    }
}

if ($user && password_verify($password, $user["password"])) {

    session_regenerate_id(true);

    $_SESSION["user_id"]      = $user["id_user"];
    $_SESSION["username"]     = $user["username"];
    $_SESSION["nama_lengkap"] = $user["nama"];

    header("Location: index.php");
    exit;
}

$_SESSION["login_error"] = "Username atau password salah.";
$_SESSION["login_username"] = $username;
header("Location: login.php");
exit;