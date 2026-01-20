<?php
session_start();

if (!isset($_SESSION['login'])) {
    $pesan = "Anda harus login terlebih dahulu!";
    header("Location: login.php?pesan=" . urlencode($pesan));
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Login</title>
</head>
<body>

<h2>Halaman dashboard</h2>
<p>Selamat datang, <b><?= $_SESSION['username']; ?></b></p>
<a href="logout.php">Logout</a>

</body>
</html>
