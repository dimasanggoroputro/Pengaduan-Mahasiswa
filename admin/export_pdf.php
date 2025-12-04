<?php
require('../vendor/setasign/fpdf/fpdf.php');
include "../config/db.php"; // Koneksi ke database

session_start();
if ($_SESSION['role'] !== 'kemahasiswaan') {
    die("Akses ditolak!");
}

// Ambil data dari database
$query = "SELECT pengaduan.*, kategori_pengaduan.nama_kategori, mahasiswa.nama 
          FROM pengaduan 
          JOIN kategori_pengaduan ON pengaduan.id_kategori = kategori_pengaduan.id_kategori
          JOIN mahasiswa ON pengaduan.id_user = mahasiswa.id_user 
          ORDER BY pengaduan.tanggal_pengaduan DESC";
$result = mysqli_query($conn, $query);

// Buat PDF
$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 14);

// Header
$pdf->Image('../assets/img/Logo_ubhara.png', 10, 10, 25); // Logo kampus
$pdf->Cell(190, 10, 'Laporan Pengaduan Mahasiswa', 0, 1, 'C');
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(190, 5, 'Universitas Bhayangkara', 0, 1, 'C');

// Gunakan MultiCell untuk alamat agar tidak kepanjangan
$pdf->SetFont('Arial', '', 10);
$pdf->MultiCell(190, 5, 'Jl. Raya Perjuangan No.81, RT.003/RW.002, Marga Mulya,', 0, 'C');
$pdf->MultiCell(190, 5, 'Kec. Bekasi Utara, Kota Bekasi, Jawa Barat 17142', 0, 'C');

$pdf->Ln(10); // Spasi setelah alamat

// Tabel Header
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(50, 205, 120); // Warna latar hijau
$pdf->SetTextColor(255, 255, 255); // Warna teks putih
$pdf->Cell(10, 10, 'No', 1, 0, 'C', true);
$pdf->Cell(40, 10, 'Nama', 1, 0, 'C', true);
$pdf->Cell(35, 10, 'Kategori', 1, 0, 'C', true);
$pdf->Cell(30, 10, 'Tanggal', 1, 0, 'C', true); // Tambahkan kolom Tanggal Pengaduan
$pdf->Cell(50, 10, 'Pesan', 1, 0, 'C', true);
$pdf->Cell(25, 10, 'Status', 1, 1, 'C', true); 

// Isi Tabel
$pdf->SetFont('Arial', '', 10);
$pdf->SetTextColor(0, 0, 0);
$no = 1;
while ($row = mysqli_fetch_assoc($result)) {
    $pdf->Cell(10, 10, $no++, 1, 0, 'C');
    $pdf->Cell(40, 10, ($row['anonim'] == 'Ya') ? 'Anonim' : $row['nama'], 1, 0);
    $pdf->Cell(35, 10, $row['nama_kategori'], 1, 0);
    $pdf->Cell(30, 10, date('d-m-Y', strtotime($row['tanggal_pengaduan'])), 1, 0, 'C'); // Format tanggal
    $pdf->Cell(50, 10, substr($row['deskripsi'], 0, 20) . '...', 1, 0);

    // Warna Status
    if ($row['status'] == 'Diproses') {
        $pdf->SetFillColor(255, 193, 7); // Kuning
    } elseif ($row['status'] == 'Selesai') {
        $pdf->SetFillColor(40, 167, 69); // Hijau
    } elseif ($row['status'] == 'Ditolak') {
        $pdf->SetFillColor(220, 53, 69); // Merah
    } else {
        $pdf->SetFillColor(108, 117, 125); // Abu-abu
    }
    $pdf->Cell(25, 10, $row['status'], 1, 1, 'C', true);
}

// Footer
$pdf->Ln(10);
$pdf->SetFont('Arial', 'I', 9);
$pdf->Cell(190, 5, 'Dicetak pada: ' . date('d-m-Y H:i:s'), 0, 1, 'R');

$pdf->Output('D', 'Laporan_Pengaduan.pdf'); // Download otomatis
?>
