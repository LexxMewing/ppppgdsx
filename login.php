<?php
// login.php
session_start();

// Fungsi untuk mencatat aktivitas
function log_activity($message) {
    $log_entry = "[" . date("Y-m-d H:i:s") . "] " . $message . "\n";
    file_put_contents('activity_log.txt', $log_entry, FILE_APPEND);
}

$error_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email_input = $_POST['email'];
    $password_input = $_POST['password'];
    $login_success = false;

    if (file_exists('user_data.txt')) {
        $users = file('user_data.txt', FILE_IGNORE_NEW_LINES);
        foreach ($users as $user) {
            list($stored_email, $stored_hash) = explode(';', $user);
            if ($stored_email === $email_input && password_verify($password_input, $stored_hash)) {
                $login_success = true;
                break;
            }
        }
    }

    if ($login_success) {
        log_activity("SUCCESS: Pengguna '$email_input' berhasil login.");
        $_SESSION['user_email'] = $email_input; // Simpan info user di session
        header('Location: dashboard.php'); // Arahkan ke dashboard
        exit();
    } else {
        log_activity("FAILED: Percobaan login gagal untuk email '$email_input'.");
        $error_message = '<p class="error">Email atau password salah!</p>';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Form Login</h2>
        <?php echo $error_message; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Email Anda" required>
            <input type="password" name="password" placeholder="Password Anda" required>
            <button type="submit">Login</button>
        </form>
        <a href="index.php">Kembali ke Halaman Utama</a>
    </div>
</body>
</html>
