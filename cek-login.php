<?php

// Panggil file ini di baris paling atas halaman yang wajib login.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["user_id"])) {
    // Halaman di dalam subfolder (pasien/, layanan/) harus naik satu tingkat.
    $folderHalaman = realpath(dirname($_SERVER["SCRIPT_FILENAME"]));
    $awalan = $folderHalaman === realpath(__DIR__) ? "" : "../";

    header("Location: " . $awalan . "login.php?status=harus_login");
    exit;
}
