<?php
include "../config/db.php";
$title = "Dashboard Mahasiswa";
include 'includes/header.php';

$id_user = $_SESSION['id_user'];

// Ambil data user dari database
$query = "SELECT mahasiswa.*, users.email
          FROM mahasiswa
          JOIN users ON mahasiswa.id_user = users.id_user
          WHERE mahasiswa.id_user = $id_user";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

$jurusan_user = $user['jurusan'];

// Jika tombol simpan ditekan
if (isset($_POST['update_profile'])) {
    $id_user = $_SESSION['id_user'];

    // Ambil data dari form
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $npm      = mysqli_real_escape_string($conn, $_POST['npm']);
    $jurusan  = mysqli_real_escape_string($conn, $_POST['jurusan']);
    $angkatan = mysqli_real_escape_string($conn, $_POST['angkatan']);

    // Update ke tabel users
    $update_user = "UPDATE users SET email='$email' WHERE id_user=$id_user";

    // Update ke tabel mahasiswa
    $update_mhs = "UPDATE mahasiswa SET nama='$nama', npm='$npm', jurusan='$jurusan', angkatan='$angkatan' WHERE id_user=$id_user";

    $user_result = mysqli_query($conn, $update_user);
    $mhs_result = mysqli_query($conn, $update_mhs);

    if ($user_result && $mhs_result) {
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
    <h2>Profil Saya</h2>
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
                            <label class="form-label">NPM</label>
                            <input type="number" name="npm" class="form-control" value="<?= $user['npm']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jurusan</label>
                            <select name="jurusan" id="jurusan" class="form-select" required>
                                <option value="">-- Pilih Jurusan --</option>
                                <option value="Informatika" <?= ($jurusan_user == 'Informatika') ? 'selected' : ''; ?>>Informatika</option>
                                <option value="Sistem Informasi" <?= ($jurusan_user == 'Sistem Informasi') ? 'selected' : ''; ?>>Sistem Informasi</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Angkatan</label>
                            <input type="number" name="angkatan" class="form-control" value="<?= $user['angkatan']; ?>" required>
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
