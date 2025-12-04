<?php
include "../config/db.php";
$title = "Dashboard Admin";
include 'includes/header.php';

// Ambil semua data pengaduan
$query = "SELECT pengaduan.*, kategori_pengaduan.nama_kategori, mahasiswa.nama
          FROM pengaduan 
          JOIN kategori_pengaduan ON pengaduan.id_kategori = kategori_pengaduan.id_kategori
          JOIN mahasiswa ON pengaduan.id_user = mahasiswa.id_user
          ORDER BY pengaduan.tanggal_pengaduan DESC
          limit 6";
$result = mysqli_query($conn, $query);

if (isset($_POST['update_status'])) {
    $id_pengaduan = $_POST['id_pengaduan'];
    $status = $_POST['status'];
    $alasan = isset($_POST['alasan']) ? mysqli_real_escape_string($conn, $_POST['alasan']) : '';

    // Query untuk update status & alasan
    $update_query = "UPDATE pengaduan SET status = '$status', alasan = '$alasan' WHERE id_pengaduan = '$id_pengaduan'";
    if (mysqli_query($conn, $update_query)) {
        $_SESSION['success'] = "Pengubahan Berhasil!";
        header("Location: dashboard.php");
        exit();
    } else {
        $_SESSION['error'] = "Pengubahan Gagal!";
        header("Location: dashboard.php");
        exit();
    }
}

include 'includes/sidebar.php';
include 'includes/topbar.php';
?>

<div class="container-fluid">
    <!-- Alert -->
    <?php if (isset($_SESSION['success'])) : ?>
        <div class="alert alert-success alert-fixed"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])) : ?>
        <div class="alert alert-danger alert-fixed"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    <!-- Alert end -->

    <?php require_once 'card_admin.php';?>
    <hr class="my-4">

<!-- unutk menampilkan card pengaduan -->
<?php include "includes/pengaduan.php"?>
<!-- end unutk menampilkan card pengaduan -->

    <a href="pengaduan_mahasiswa.php" class="btn btn-warning mb-3">Lihat Semuanya</a>
</div>

<?php include "includes/footer.php"; ?>