<?php
include "../config/db.php";
$title = "Dashboard Mahasiswa";
include 'includes/header.php';

$id_user = $_SESSION['id_user'];

// Ambil data user dari database
$query = "SELECT kemahasiswaan.*, users.email
          FROM kemahasiswaan
          JOIN users ON kemahasiswaan.id_user = users.id_user
          WHERE kemahasiswaan.id_user = $id_user";
$result = mysqli_query($conn, $query);

$user = mysqli_fetch_assoc($result);

// Jika tombol simpan ditekan
if (isset($_POST['update_profile'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $no = mysqli_real_escape_string($conn, $_POST['no']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    // Update Nama & Email ke tabel users
    $update_user = "UPDATE users SET  email='$email' WHERE id_user=$id_user";

    // Update No Telepon & Alamat ke tabel kemahasiswaan
    $update_kemahasiswaan = "UPDATE kemahasiswaan SET nama='$nama', no_telp='$no', alamat='$alamat' WHERE id_user=$id_user";
    
    $user_result = mysqli_query($conn, $update_user);
    $kemahasiswaan_result = mysqli_query($conn, $update_kemahasiswaan);

    if ($user_result && $kemahasiswaan_result) {
        $_SESSION['success'] = "Profil berhasil diperbarui!";
        header("Location: profile.php");
        exit();
    } else {
        $_SESSION['error'] = "Gagal memperbarui profil.";
    }
}

// Jika tombol ganti password ditekan
if (isset($_POST['change_password'])) {
    $old_pass = mysqli_real_escape_string($conn, $_POST['old_password']);
    $new_pass = mysqli_real_escape_string($conn, $_POST['new_password']);
    $confirm_pass = mysqli_real_escape_string($conn, $_POST['confirm_password']);

    // Cek password lama
    $pass_query = "SELECT password FROM users WHERE id_user = $id_user";
    $pass_result = mysqli_query($conn, $pass_query);
    $row = mysqli_fetch_assoc($pass_result);

    if (password_verify($old_pass, $row['password'])) {
        if ($new_pass === $confirm_pass) {
            $new_hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
            $update_pass_query = "UPDATE users SET password='$new_hashed_pass' WHERE id_user=$id_user";
            if (mysqli_query($conn, $update_pass_query)) {
                $_SESSION['success'] = "Password berhasil diubah!";
                header("Location: profile.php");
                exit();
            } else {
                $_SESSION['error'] = "Gagal mengubah password.";
            }
        } else {
            $_SESSION['error'] = "Konfirmasi password tidak cocok.";
        }
    } else {
        $_SESSION['error'] = "Password lama salah.";
    }
}

include 'includes/sidebar.php';
include 'includes/topbar.php';
?>


<div class="container mt-4">
    <h4>Profil Saya</h4>
    <!-- Alert -->
    <?php if (isset($_SESSION['success'])) : ?>
        <div class="alert alert-success alert-fixed"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])) : ?>
        <div class="alert alert-danger alert-fixed"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    <!-- Alert end -->


    <div class="row">
        <!-- Kolom Form Edit Profil -->
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Edit Profil</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control" value="<?= $user['nama']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= $user['email']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">No Telepon</label>
                            <input type="number" name="no" class="form-control" value="<?= $user['no_telp']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <input type="text" name="alamat" class="form-control" value="<?= $user['alamat']; ?>" required>
                        </div>
    
                        <button type="submit" name="update_profile" class="btn btn-success w-100">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Kolom Form Ganti Password -->
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0">Ganti Password</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Password Lama</label>
                            <input type="password" name="old_password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password" name="new_password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>

                        <button type="submit" name="change_password" class="btn btn-warning w-100 text-white">Ganti Password</button>
                    </form>
                </div>
            </div>
        </div>

    </div>

</div>
<?php include 'includes/footer.php'; ?>
