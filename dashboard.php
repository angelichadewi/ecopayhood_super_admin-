<?php
require_once 'config.php';

// Cek session - jika belum login, redirect ke login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Ambil data petugas dari database
$query = "SELECT * FROM petugas ORDER BY waktu_bergabung DESC";
$result = mysqli_query($conn, $query);

// Cek jika ada pesan sukses dari operasi CRUD
$success = isset($_GET['success']) ? $_GET['success'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - EcoPreneur</title>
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
                <span>EcoPayhood - Manajemen Petugas</span>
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
                <h1><i class="fas fa-users"></i> Data Petugas Komunitas</h1>
                <a href="add_petugas.php" class="btn btn-success">
                    <i class="fas fa-plus"></i> Tambah Petugas
                </a>
            </div>

            <?php if ($success == 'added'): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Data petugas berhasil ditambahkan!
                </div>
            <?php elseif ($success == 'updated'): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Data petugas berhasil diperbarui!
                </div>
            <?php elseif ($success == 'deleted'): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Data petugas berhasil dihapus!
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Waktu Bergabung</th>
                                <th>Nama Lengkap</th>
                                <th>Alamat</th>
                                <th>No Telepon</th>
                                <th>Username</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($result) > 0) {
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>";
                                    echo "<td>" . $no++ . "</td>";
                                    echo "<td>" . date('d/m/Y', strtotime($row['waktu_bergabung'])) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['nama_lengkap']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['alamat']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['no_telpon']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                                    echo "<td>";
                                    echo "<div class='action-buttons'>";
                                    echo "<a href='view_petugas.php?id=" . $row['id'] . "' class='btn btn-info btn-sm' title='Lihat Detail'>";
                                    echo "<i class='fas fa-eye'></i> View";
                                    echo "</a>";
                                    echo "<a href='edit_petugas.php?id=" . $row['id'] . "' class='btn btn-warning btn-sm' title='Edit Data'>";
                                    echo "<i class='fas fa-edit'></i> Edit";
                                    echo "</a>";
                                    echo "<a href='delete_petugas.php?id=" . $row['id'] . "' class='btn btn-danger btn-sm' title='Hapus Data' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>";
                                    echo "<i class='fas fa-trash'></i> Delete";
                                    echo "</a>";
                                    echo "</div>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='7' style='text-align: center; padding: 40px;'>";
                                echo "<i class='fas fa-inbox' style='font-size: 48px; color: #ccc; display: block; margin-bottom: 10px;'></i>";
                                echo "Belum ada data petugas";
                                echo "</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div style="margin-top: 20px; padding: 15px; background: #fff; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                <p style="margin: 0; color: #666; font-size: 14px;">
                    <i class="fas fa-info-circle"></i>
                    Total Petugas: <strong><?php echo mysqli_num_rows($result); ?></strong> orang
                </p>
            </div>
        </div>
    </div>
</body>
</html>
