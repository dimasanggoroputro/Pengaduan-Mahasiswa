<?php
include "../config/db.php";
$title = "Tambah Admin";
include 'includes/header.php';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $no = $_POST['no'];
    $alamat = $_POST['alamat'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'kemahasiswaan'; // default role admin

    // insert ke tabel users dan kemahasiswaan
    $user_query = "INSERT INTO users (email, password, role) VALUES ('$email', '$password', '$role')";

    $kemahasiswaan_query = "INSERT INTO kemahasiswaan (nama, no_telp, alamat) VALUES ('$nama', '$no', '$alamat')";

    $run_user = mysqli_query($conn, $query);
    $run_kemahasiswaan = mysqli_query($conn, $kemahasiswaan_query);
    
    if ($run_user && $run_kemahasiswaan) {
        $_SESSION['success'] = "Admin berhasil ditambahkan!";
        header("Location: dashboard.php");
        exit();
    } else {
        $_SESSION['error'] = "Gagal menambahkan admin!";
        header("Location: tambah_admin.php");
        exit();
    }
}

include 'includes/sidebar.php';
include 'includes/topbar.php';

?>

<div class="container mt-5">
    <h4>Tambah Admin Baru</h4>

    <!-- Alert -->
    <?php if (isset($_SESSION['success'])) : ?>
        <div class="alert alert-success alert-fixed"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])) : ?>
        <div class="alert alert-danger alert-fixed"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    <!-- Alert end -->

    <form method="POST">
        <div class="mb-3">
            <label for="nama" class="form-label">Nama </label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email </label>
            <input type="email" name="email" class="form-control" required>
        </div>
        
        <div class="mb-3">
            <label for="no" class="form-label">No Telepon </label>
            <input type="number" name="no" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat </label>
            <input type="text" name="alamat" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" name="submit" class="btn btn-success">Simpan</button>
        <a href="dashboard.php" class="btn btn-secondary">Batal</a>
    </form>


</div>
<?php include 'includes/footer.php'; ?>
