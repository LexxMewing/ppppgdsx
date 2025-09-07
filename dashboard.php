<?php
// dashboard.php
session_start();

// Cek apakah pengguna sudah login atau belum
if (!isset($_SESSION['user_email'])) {
    header('Location: login.php'); // Jika belum, tendang ke halaman login
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Selamat Datang di Dashboard</h2>
        <p>Anda berhasil login sebagai: <strong><?php echo htmlspecialchars($_SESSION['user_email']); ?></strong></p>
        <p>Ini adalah halaman yang dilindungi.</p>
        <br>
        <a href="logout.php">Logout</a>
        <hr>
        <a href="activity_log.txt" target="_blank">Lihat Log Aktivitas (Admin)</a>
    </div>
</body>
</html>
