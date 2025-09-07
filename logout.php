<?php
// logout.php
session_start();

// Fungsi untuk mencatat aktivitas
function log_activity($message) {
    $log_entry = "[" . date("Y-m-d H:i:s") . "] " . $message . "\n";
    file_put_contents('activity_log.txt', $log_entry, FILE_APPEND);
}

// Catat aktivitas logout sebelum menghapus session
if (isset($_SESSION['user_email'])) {
    log_activity("LOGOUT: Pengguna '" . $_SESSION['user_email'] . "' telah logout.");
}

// Hapus semua variabel session
session_unset();

// Hancurkan session
session_destroy();

// Arahkan kembali ke halaman utama
header('Location: index.php');
exit();
?>
