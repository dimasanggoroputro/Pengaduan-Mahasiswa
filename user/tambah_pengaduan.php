<?php
include "../config/db.php";
$title = "Buat Pengaduan";
include "includes/header.php";


// Ambil kategori dari database
$kategoriQuery = "SELECT * FROM kategori_pengaduan";
$kategoriResult = mysqli_query($conn, $kategoriQuery);

// Handle form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_user = $_SESSION['id_user'];
    $id_kategori = $_POST['id_kategori'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal_pengaduan = date("Y-m-d H:i:s");

// Upload bukti (opsional)
    $bukti = null;
    if (!empty($_FILES['bukti']['name'])) {
        $uploadDir = __DIR__ . "/../assets/img/Bukti/"; // Path absolut ke folder Bukti
        $filename = time() . "_" . basename($_FILES['bukti']['name']); // Nama unik
        $targetFilePath = $uploadDir . $filename; 

        // Cek apakah folder tersedia, kalau belum buat otomatis
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Coba upload file
        if (move_uploaded_file($_FILES['bukti']['tmp_name'], $targetFilePath)) {
            $bukti = "assets/img/Bukti/" . $filename; // Path yang akan disimpan di database
        } else {
            echo "<div class='alert alert-danger'>Gagal mengupload bukti!</div>";
            $bukti = null;
        }
    }


    $anonim = isset($_POST['anonim']) ? 'Ya' : 'Tidak'; // Cek apakah dicentang

    $query = "INSERT INTO pengaduan (id_user, id_kategori, deskripsi, tanggal_pengaduan, bukti, anonim) 
              VALUES ('$id_user', '$id_kategori', '$deskripsi', '$tanggal_pengaduan', '$bukti', '$anonim')";
    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Pengaduan berhasil dibuat!";
        header("Location: pengaduan_mahasiswa.php");
        exit();
    } else {
        $_SESSION['error'] = "Gagal membuat pengaduan: ";
        header("Location: tambah_pengaduan.php");
        exit();
    }
}
include "includes/sidebar.php";
include "includes/topbar.php";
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

<h2 class="mb-4">Buat Pengaduan</h2>


<form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label">Kategori Pengaduan</label>
        <select name="id_kategori" class="form-control" required>
            <option value="">Pilih Kategori</option>
            <?php while ($row = mysqli_fetch_assoc($kategoriResult)) : ?>
                <option value="<?= $row['id_kategori']; ?>"><?= $row['nama_kategori']; ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="mb-3">
     <label>
        <input type="checkbox" name="anonim" value="Ya"> Kirim sebagai Anonim
    </label>

    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi Pengaduan</label>
        <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Upload Bukti (Opsional)</label>
        <input type="file" name="bukti" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Kirim Pengaduan</button>
    <a href="pengaduan_mahasiswa.php" class="btn btn-warning">Kembali</a>

</form>
</div>

<?php include "includes/footer.php"; ?>
