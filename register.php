<?php
// register.php
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Validasi sederhana
    if (empty($email) || empty($password)) {
        $message = '<p class="error">Email dan password tidak boleh kosong!</p>';
    } else {
        // Hash password sebelum disimpan
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Simpan data pengguna ke file user_data.txt
        $data_to_save = $email . ";" . $hashed_password . "\n";
        file_put_contents('user_data.txt', $data_to_save, FILE_APPEND);

        $message = '<p style="color:green;">Registrasi berhasil! Silakan <a href="login.php">login</a>.</p>';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registrasi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Form Registrasi</h2>
        <?php echo $message; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Email Anda" required>
            <input type="password" name="password" placeholder="Password Anda" required>
            <button type="submit">Daftar</button>
        </form>
        <a href="index.php">Kembali ke Halaman Utama</a>
    </div>
</body>
</html>
