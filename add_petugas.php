<?php
require_once 'config.php';

// Cek session
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

// Proses tambah data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $waktu_bergabung = mysqli_real_escape_string($conn, $_POST['waktu_bergabung']);
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $no_telpon = mysqli_real_escape_string($conn, $_POST['no_telpon']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Validasi
    if (empty($waktu_bergabung) || empty($nama_lengkap) || empty($alamat) || empty($no_telpon) || empty($username) || empty($password)) {
        $error = "Semua field harus diisi!";
    } else {
        // Cek username sudah ada atau belum
        $check_query = "SELECT id FROM petugas WHERE username = '$username'";
        $check_result = mysqli_query($conn, $check_query);

        if (mysqli_num_rows($check_result) > 0) {
            $error = "Username sudah digunakan!";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // Insert data
            $query = "INSERT INTO petugas (waktu_bergabung, nama_lengkap, alamat, no_telpon, username, password)
                      VALUES ('$waktu_bergabung', '$nama_lengkap', '$alamat', '$no_telpon', '$username', '$hashed_password')";

            if (mysqli_query($conn, $query)) {
                header("Location: dashboard.php?success=added");
                exit();
            } else {
                $error = "Gagal menambahkan data: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Petugas - EcoPreneur</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="background: #f5f5f5;">
    <div class="dashboard-container">
        <!-- Navbar -->
        <nav class="navbar">
            <div class="navbar-brand">
                <div class="navbar-logo">
    <img src="G 1.png" alt="Logo" class="logo-img">
</div>
                <span>EcoPayhood</span>
            </div>
            <div class="navbar-menu">
                <span>
                    <i class="fas fa-user-circle"></i>
                    <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>
                </span>
                <a href="logout.php" class="btn btn-danger btn-sm">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="main-content">
            <div class="page-header">
                <h1><i class="fas fa-user-plus"></i> Tambah Petugas Baru</h1>
                <a href="dashboard.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>

            <div class="form-container">
                <div class="card">
                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="waktu_bergabung">
                                    <i class="fas fa-calendar"></i> Waktu Bergabung *
                                </label>
                                <input
                                    type="date"
                                    id="waktu_bergabung"
                                    name="waktu_bergabung"
                                    class="form-control"
                                    required
                                    value="<?php echo isset($_POST['waktu_bergabung']) ? $_POST['waktu_bergabung'] : ''; ?>">
                            </div>

                            <div class="form-group">
                                <label for="no_telpon">
                                    <i class="fas fa-phone"></i> No Telepon *
                                </label>
                                <input
                                    type="tel"
                                    id="no_telpon"
                                    name="no_telpon"
                                    class="form-control"
                                    placeholder="Contoh: 081234567890"
                                    required
                                    value="<?php echo isset($_POST['no_telpon']) ? htmlspecialchars($_POST['no_telpon']) : ''; ?>">
                            </div>
                        </div>

                        <div class="form-group form-full">
                            <label for="nama_lengkap">
                                <i class="fas fa-user"></i> Nama Lengkap *
                            </label>
                            <input
                                type="text"
                                id="nama_lengkap"
                                name="nama_lengkap"
                                class="form-control"
                                placeholder="Masukkan nama lengkap"
                                required
                                value="<?php echo isset($_POST['nama_lengkap']) ? htmlspecialchars($_POST['nama_lengkap']) : ''; ?>">
                        </div>

                        <div class="form-group form-full">
                            <label for="alamat">
                                <i class="fas fa-map-marker-alt"></i> Alamat *
                            </label>
                            <textarea
                                id="alamat"
                                name="alamat"
                                class="form-control"
                                placeholder="Masukkan alamat lengkap"
                                required><?php echo isset($_POST['alamat']) ? htmlspecialchars($_POST['alamat']) : ''; ?></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="username">
                                    <i class="fas fa-user-tag"></i> Username *
                                </label>
                                <input
                                    type="text"
                                    id="username"
                                    name="username"
                                    class="form-control"
                                    placeholder="Username untuk login"
                                    required
                                    value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                            </div>

                            <div class="form-group">
                                <label for="password">
                                    <i class="fas fa-lock"></i> Password *
                                </label>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Minimal 6 karakter"
                                    required
                                    minlength="6">
                            </div>
                        </div>

                        <div class="form-actions">
                            <a href="dashboard.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
