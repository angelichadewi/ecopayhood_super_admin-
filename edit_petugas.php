<?php
require_once 'config.php';

// Cek session
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$error = '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: dashboard.php");
    exit();
}

// Ambil data petugas berdasarkan ID
$query = "SELECT * FROM petugas WHERE id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header("Location: dashboard.php");
    exit();
}

$petugas = mysqli_fetch_assoc($result);

// Proses update data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $waktu_bergabung = mysqli_real_escape_string($conn, $_POST['waktu_bergabung']);
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $no_telpon = mysqli_real_escape_string($conn, $_POST['no_telpon']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Validasi
    if (empty($waktu_bergabung) || empty($nama_lengkap) || empty($alamat) || empty($no_telpon) || empty($username)) {
        $error = "Semua field (kecuali password) harus diisi!";
    } else {
        // Cek username jika diubah
        if ($username != $petugas['username']) {
            $check_query = "SELECT id FROM petugas WHERE username = '$username' AND id != $id";
            $check_result = mysqli_query($conn, $check_query);

            if (mysqli_num_rows($check_result) > 0) {
                $error = "Username sudah digunakan!";
            }
        }

        if (empty($error)) {
            // Update query
            $update_query = "UPDATE petugas SET
                            waktu_bergabung = '$waktu_bergabung',
                            nama_lengkap = '$nama_lengkap',
                            alamat = '$alamat',
                            no_telpon = '$no_telpon',
                            username = '$username'";

            // Jika password diisi, update password juga
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                $update_query .= ", password = '$hashed_password'";
            }

            $update_query .= " WHERE id = $id";

            if (mysqli_query($conn, $update_query)) {
                header("Location: dashboard.php?success=updated");
                exit();
            } else {
                $error = "Gagal mengupdate data: " . mysqli_error($conn);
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
    <title>Edit Petugas - EcoPreneur</title>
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
                <h1><i class="fas fa-edit"></i> Edit Data Petugas</h1>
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
                                    value="<?php echo isset($_POST['waktu_bergabung']) ? $_POST['waktu_bergabung'] : $petugas['waktu_bergabung']; ?>">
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
                                    required
                                    value="<?php echo isset($_POST['no_telpon']) ? htmlspecialchars($_POST['no_telpon']) : htmlspecialchars($petugas['no_telpon']); ?>">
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
                                required
                                value="<?php echo isset($_POST['nama_lengkap']) ? htmlspecialchars($_POST['nama_lengkap']) : htmlspecialchars($petugas['nama_lengkap']); ?>">
                        </div>

                        <div class="form-group form-full">
                            <label for="alamat">
                                <i class="fas fa-map-marker-alt"></i> Alamat *
                            </label>
                            <textarea
                                id="alamat"
                                name="alamat"
                                class="form-control"
                                required><?php echo isset($_POST['alamat']) ? htmlspecialchars($_POST['alamat']) : htmlspecialchars($petugas['alamat']); ?></textarea>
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
                                    required
                                    value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : htmlspecialchars($petugas['username']); ?>">
                            </div>

                            <div class="form-group">
                                <label for="password">
                                    <i class="fas fa-lock"></i> Password (Kosongkan jika tidak diubah)
                                </label>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Kosongkan jika tidak ingin mengubah password"
                                    minlength="6">
                            </div>
                        </div>

                        <div class="form-actions">
                            <a href="dashboard.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
