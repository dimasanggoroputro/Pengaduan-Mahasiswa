<?php
include "../config/db.php";

// Ambil kategori & status yang dipilih
$kategori_filter = isset($_GET['kategori']) && $_GET['kategori'] != '' ? $_GET['kategori'] : null;
$status_filter = isset($_GET['status']) && $_GET['status'] != '' ? $_GET['status'] : null;

// Query dasar
$query = "SELECT pengaduan.*, kategori_pengaduan.nama_kategori, mahasiswa.nama
          FROM pengaduan 
          JOIN kategori_pengaduan ON pengaduan.id_kategori = kategori_pengaduan.id_kategori
          JOIN mahasiswa ON pengaduan.id_user = mahasiswa.id_user";

// Tambahkan filter jika kategori/status dipilih
$filters = [];
if ($kategori_filter) {
    $filters[] = "pengaduan.id_kategori = '$kategori_filter'";
}
if ($status_filter) {
    $filters[] = "pengaduan.status = '$status_filter'";
}

if (!empty($filters)) {
    $query .= " WHERE " . implode(" AND ", $filters);
}

if (isset($_POST['update_status'])) {
    $id_pengaduan = $_POST['id_pengaduan'];
    $status = $_POST['status'];
    $alasan = isset($_POST['alasan']) ? mysqli_real_escape_string($conn, $_POST['alasan']) : '';

    // Query untuk update status & alasan
    $update_query = "UPDATE pengaduan SET status = '$status', alasan = '$alasan' WHERE id_pengaduan = '$id_pengaduan'";

    if (mysqli_query($conn, $update_query)) {
        $_SESSION['success'] = "Pengubahan Berhasil!";
        header("Location: pengaduan_mahasiswa.php");
        exit();
    } else {
        $_SESSION['error'] = "Pengubahan Gagal!";
        header("Location: pengaduan_mahasiswa.php");
        exit();
    }
}

$query .= " ORDER BY pengaduan.tanggal_pengaduan DESC";
$result = mysqli_query($conn, $query);
$total_pengaduan = mysqli_num_rows($result); // Hitung jumlah pengaduan

// Include header, sidebar, and topbar
$title = "Dashboard Admin";
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/topbar.php';?>

<div class="container-fluid">
    <!-- Alert -->
        <?php if (isset($_SESSION['success'])) : ?>
            <div class="alert alert-success alert-fixed"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])) : ?>
            <div class="alert alert-danger alert-fixed"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
    <!-- Alert end -->

    <div class="d-flex justify-content-between align-items-center">
        <h4 class="mb-4">Dashboard Admin - Kelola Pengaduan</h4>
        
        <a href="export_pdf.php" class="btn btn-danger">
            <i class="fas fa-file-pdf"></i> Download PDF
        </a>
    </div>

    <!-- Filter Kategori & Status -->
    <form method="GET" action="">
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="kategori">Filter Kategori:</label>
                <select name="kategori" id="kategori" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    <?php
                    $kategori_query = "SELECT * FROM kategori_pengaduan";
                    $kategori_result = mysqli_query($conn, $kategori_query);
                    while ($kategori = mysqli_fetch_assoc($kategori_result)) :
                    ?>
                        <option value="<?= $kategori['id_kategori']; ?>" 
                            <?= (isset($_GET['kategori']) && $_GET['kategori'] == $kategori['id_kategori']) ? 'selected' : ''; ?>>
                            <?= $kategori['nama_kategori']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label for="status">Filter Status:</label>
                <select name="status" id="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="Dikirim" <?= ($status_filter == 'Dikirim') ? 'selected' : ''; ?>>Dikirim</option>
                    <option value="Diproses" <?= ($status_filter == 'Diproses') ? 'selected' : ''; ?>>Diproses</option>
                    <option value="Selesai" <?= ($status_filter == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                    <option value="Ditolak" <?= ($status_filter == 'Ditolak') ? 'selected' : ''; ?>>Ditolak</option>
                </select>
            </div>
        </div>
    </form>

<!-- unutk menampilkan card pengaduan -->
<?php include "includes/pengaduan.php"?>
</div>

<?php include "includes/footer.php"; ?>
