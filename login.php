<?php
require_once 'config.php';

// Pastikan session aktif
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Jika sudah login → ke dashboard
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: dashboard.php");
    exit();
}

$error = '';

// Proses login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Query user
    $query = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
    $result = mysqli_query($conn, $query);

    // Cek error query
    if (!$result) {
        die("Query Error: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        // Verifikasi password (hash)
        if (password_verify($password, $user['password'])) {
            $_SESSION['logged_in'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Username atau password salah!";
        }
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EcoPayhood</title>

    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

<!-- HEADER / LOGO POJOK KIRI ATAS -->
<div class="main-header">
    <img src="G 1.png" alt="Logo" class="logo-img">
    <div class="logo-text">
        <h2>EcoPayhood</h2>
        <p>Hijau Bersama, Untung Bersama</p>
    </div>
</div>

<div class="login-container">

    <!-- LEFT PANEL (Hijau dengan ilustrasi) -->
    <div class="login-left">
        <img src="logo.png" alt="Welcome Illustration" class="main-img">
        <h1>Hallo Greenie team</h1>
        <p>Senang melihat Anda kembali, silakan masuk untuk melanjutkan aktivitas Anda.</p>
    </div>

    <!-- RIGHT PANEL (Form Login) -->
    <div class="login-right">
        <div class="login-box">
            <h3>Masuk Akun</h3>

            <?php if (!empty($error)): ?>
                <div class="alert"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">

                <label>Nama Petugas</label>
                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" placeholder="Masukan nama petugas" required>
                </div>

                <label>Kata Sandi</label>
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Masukan kata sandi" required>
                </div>

                <button type="submit">Masuk</button>

            </form>

            <p class="divider">Atau Masuk dengan</p>
            <img src="logo Google.png" alt="Google Login" class="google">

        </div>
    </div>

</div>

<!-- DEMO LOGIN INFO -->
<div class="testing-box">
    <b>Demo Login</b><br>
    Username: <code>admin</code><br>
    Password: <code>password</code>
</div>

</body>
</html>
