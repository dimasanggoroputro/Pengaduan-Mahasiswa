<?php
include "../config/db.php";
$title = "Dashboard Mahasiswa";
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/topbar.php';

// Ambil data pengaduan user
$id_user = $_SESSION['id_user'];
$query = "SELECT pengaduan.*, kategori_pengaduan.nama_kategori, mahasiswa.nama
          FROM pengaduan 
          JOIN kategori_pengaduan ON pengaduan.id_kategori = kategori_pengaduan.id_kategori
          JOIN mahasiswa ON pengaduan.id_user = mahasiswa.id_user
          WHERE pengaduan.id_user = $id_user
          ORDER BY pengaduan.tanggal_pengaduan DESC
          limit 6";
$result = mysqli_query($conn, $query);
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

  <!-- Banner Slider -->
  <div id="bannerCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="../assets/img/Banner/Banner 1.png" class="d-block w-100 rounded" alt="Banner 1">
            </div>
            <div class="carousel-item">
                <img src="../assets/img/Banner/Banner 2.png" class="d-block w-100 rounded" alt="Banner 2">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>
    </div>

    <hr class="my-0 mb-4">

    <h3 class="mb-4">Pengaduan Anda</h3>
    
    <div class="row">
    <?php while ($row = mysqli_fetch_assoc($result)) : 
            // Menentukan warna berdasarkan status
            $statusClass = ($row['status'] == 'Diproses') ? 'warning' : 
                           (($row['status'] == 'Selesai') ? 'success' : 
                           (($row['status'] == 'Ditolak') ? 'danger' : 'secondary'));
    ?>
        <div class="col-md-4 mb-3">
            <div class="card border-<?= $statusClass; ?> text-<?= $statusClass; ?>">
                <div class="card-body">
                    <h5 class="card-title"><?= ($row['anonim'] == 'Ya') ? 'Anonim' : $row['nama']; ?></h5>
                    <h6 class="card-subtitle mb-2 text-muted"><?= $row['nama_kategori']; ?></h6>
                    <p class="card-text"><?= substr($row['deskripsi'], 0, 50) . '...'; ?></p>

                    <div class="d-flex align-items-center justify-content-between">
                        <!-- Status Badge -->
                        <span class="badge bg-<?= $statusClass; ?>"><?= $row['status']; ?></span>

                        <div class="d-flex">
                            <!-- Tombol Detail -->
                            <button class="btn btn-sm btn-warning text-white" data-bs-toggle="modal" 
                                data-bs-target="#detailModal<?= $row['id_pengaduan']; ?>">
                                <i class="fa-solid fa-circle-info"></i> Detail
                                </button>
                            
                            <!-- Tombol Hapus dengan Icon -->
                            <button type="button" class="btn btn-sm" data-bs-toggle="modal" data-bs-target="#modalDelete<?= $row['id_pengaduan']; ?>">
                                <i class="fas fa-trash" style="color: #dc3545;"></i>
                            </button>

                        </div>    
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Detail -->
        <div class="modal fade" id="detailModal<?= $row['id_pengaduan']; ?>" tabindex="-1" 
            aria-labelledby="modalLabel<?= $row['id_pengaduan']; ?>" aria-hidden="true">
            <div class="modal-dialog modal-lg"> <!-- Tambahkan modal-lg agar lebih besar -->
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel<?= $row['id_pengaduan']; ?>">
                            Detail Pengaduan
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <!-- Kolom Kiri (Gambar) -->
                            <div class="col-md-5 text-center align-self-center">
                                <?php if (!empty($row['bukti'])) : ?>
                                    <img src="../<?= $row['bukti']; ?>" alt="Bukti" class="img-fluid rounded shadow">
                                <?php else : ?>
                                    <p class="text-muted">Tidak ada bukti</p>
                                <?php endif; ?>
                            </div>
                            <!-- Kolom Kanan (Detail Informasi) -->
                            <div class="col-md-7">
                                <p><strong>Nama:</strong> <?= ($row['anonim'] == 'Ya') ? 'Anonim' : $row['nama']; ?></p>
                                <p><strong>Kategori:</strong> <?= $row['nama_kategori']; ?></p>
                                <p><strong>Pesan:</strong> <?= $row['deskripsi']; ?></p>
                                <p><strong>Tanggal Dikirim:</strong> <?= $row['tanggal_pengaduan']; ?></p>
                                <p><strong>Status:</strong> <span class="badge bg-<?= $statusClass; ?>"><?= $row['status']; ?></span>
                                </p>
                                <p><strong>Alasan:</strong> <?= !empty($row['alasan']) ? $row['alasan'] : 'Tidak ada alasan dari admin'; ?> </p>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end -->

        <!-- Modal Delete -->
        <?php include 'includes/modal_delete.php'; ?>
        <!-- end -->

        <?php endwhile; ?>
    </div>
    <a href="pengaduan_mahasiswa.php" class="btn btn-warning mb-3">Lihat Semuanya</a>

</div>



<?php include "includes/footer.php"; ?>
