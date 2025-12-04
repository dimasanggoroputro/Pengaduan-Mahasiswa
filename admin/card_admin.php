<?php

// Total Pengaduan
$query_total = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pengaduan");
$total_pengaduan = mysqli_fetch_assoc($query_total)['total'];

// Pengaduan Selesai (Success)
$query_selesai = mysqli_query($conn, "SELECT COUNT(*) AS selesai FROM pengaduan WHERE status='Selesai'");
$pengaduan_selesai = mysqli_fetch_assoc($query_selesai)['selesai'];

// Pengaduan Diproses
$query_diproses = mysqli_query($conn, "SELECT COUNT(*) AS diproses FROM pengaduan WHERE status='Diproses'");
$pengaduan_diproses = mysqli_fetch_assoc($query_diproses)['diproses'];

// Pengaduan Ditolak
$query_ditolak = mysqli_query($conn, "SELECT COUNT(*) AS ditolak FROM pengaduan WHERE status='Ditolak'");
$pengaduan_ditolak = mysqli_fetch_assoc($query_ditolak)['ditolak'];
?>

    <div class="row">
        <!-- Total Pengaduan -->
        <div class="col-md-3">
            <div class="card text-white bg-primary shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Total Pengaduan</h5>
                    <h3> <?= $total_pengaduan; ?> </h3>
                </div>
            </div>
        </div>

        <!-- Pengaduan Selesai -->
        <div class="col-md-3">
            <div class="card text-white bg-success shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Pengaduan Selesai</h5>
                    <h3><?= $pengaduan_selesai; ?></h3>
                </div>
            </div>
        </div>

        <!-- Pengaduan Diproses -->
        <div class="col-md-3">
            <div class="card text-white bg-warning shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Sedang Diproses</h5>
                    <h3><?= $pengaduan_diproses; ?></h3>
                </div>
            </div>
        </div>

        <!-- Pengaduan Ditolak -->
        <div class="col-md-3">
            <div class="card text-white bg-danger shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Pengaduan Ditolak</h5>
                    <h3><?= $pengaduan_ditolak; ?></h3>
                </div>
            </div>
        </div>
    </div>
