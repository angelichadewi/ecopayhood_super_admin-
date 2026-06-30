<?php
require_once 'config.php';

// Cek session
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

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
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Petugas - EcoPreneur</title>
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
                <h1><i class="fas fa-user"></i> Detail Data Petugas</h1>
                <div style="display: flex; gap: 10px;">
                    <a href="edit_petugas.php?id=<?php echo $petugas['id']; ?>" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="form-container">
                <div class="card">
                    <div style="text-align: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid var(--lighter-green);">
                        <div style="width: 120px; height: 120px; background: linear-gradient(135deg, var(--primary-green), var(--dark-green)); border-radius: 50%; margin: 0 auto 15px; display: flex; align-items: center; justify-content: center; font-size: 48px; color: white;">
                            👤
                        </div>
                        <h2 style="color: var(--primary-green); margin: 0;">
                            <?php echo htmlspecialchars($petugas['nama_lengkap']); ?>
                        </h2>
                        <p style="color: var(--text-light); margin: 5px 0 0 0;">
                            <i class="fas fa-user-tag"></i> @<?php echo htmlspecialchars($petugas['username']); ?>
                        </p>
                    </div>

                    <div class="detail-grid">
                        <div class="detail-item">
                            <div class="detail-label">
                                <i class="fas fa-calendar"></i> Waktu Bergabung
                            </div>
                            <div class="detail-value">
                                <?php echo date('d F Y', strtotime($petugas['waktu_bergabung'])); ?>
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">
                                <i class="fas fa-phone"></i> No Telepon
                            </div>
                            <div class="detail-value">
                                <?php echo htmlspecialchars($petugas['no_telpon']); ?>
                            </div>
                        </div>

                        <div class="detail-item" style="grid-column: 1 / -1;">
                            <div class="detail-label">
                                <i class="fas fa-map-marker-alt"></i> Alamat Lengkap
                            </div>
                            <div class="detail-value">
                                <?php echo nl2br(htmlspecialchars($petugas['alamat'])); ?>
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">
                                <i class="fas fa-user-tag"></i> Username
                            </div>
                            <div class="detail-value">
                                <?php echo htmlspecialchars($petugas['username']); ?>
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">
                                <i class="fas fa-lock"></i> Password
                            </div>
                            <div class="detail-value">
                                ••••••••
                                <small style="color: var(--text-light); display: block; margin-top: 5px;">
                                    (Terenkripsi untuk keamanan)
                                </small>
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">
                                <i class="fas fa-clock"></i> Dibuat Pada
                            </div>
                            <div class="detail-value">
                                <?php echo date('d F Y, H:i', strtotime($petugas['created_at'])); ?>
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">
                                <i class="fas fa-sync"></i> Terakhir Diupdate
                            </div>
                            <div class="detail-value">
                                <?php echo date('d F Y, H:i', strtotime($petugas['updated_at'])); ?>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="delete_petugas.php?id=<?php echo $petugas['id']; ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data petugas ini?')">
                            <i class="fas fa-trash"></i> Hapus Data
                        </a>
                        <a href="edit_petugas.php?id=<?php echo $petugas['id']; ?>" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit Data
                        </a>
                        <a href="dashboard.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Tutup
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
