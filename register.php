<?php
include "config/db.php";


if (isset($_POST['register'])) {
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // hash password
    $npm = $_POST['npm'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $angkatan = $_POST['angkatan'];

    // 1. Simpan ke tabel users
    $query_user = "INSERT INTO users (email, password, role) VALUES ('$email', '$password', 'mahasiswa')";
    $run_user = mysqli_query($conn, $query_user);

    if ($run_user) {
        $id_user = mysqli_insert_id($conn); // ambil id user terakhir yg disimpan

        // 2. Simpan ke tabel mahasiswa
        $query_mahasiswa = "INSERT INTO mahasiswa (id_user, npm, nama, jurusan, angkatan)
                            VALUES ('$id_user', '$npm', '$nama', '$jurusan', '$angkatan')";
        $run_mahasiswa = mysqli_query($conn, $query_mahasiswa);

        if ($run_mahasiswa) {
            header("Location: login.php");
            $success_message = "Registrasi berhasil! Silakan login.";

        } else {
            $error= "Gagal simpan data mahasiswa: " . mysqli_error($conn);
        }
    } else {
        $error = "Gagal simpan data user: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <style>
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #50c878, #2e8b57);
            color: white;
        }
        .registrasi-container {
            background: white;
            color: black;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.2);
        }
        .registrasi-logo {
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .registrasi-logo img {
            max-width: 200px;
        }
        .registrasi-form {
            padding: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 registrasi-container d-flex">
                <!-- Logo di kiri -->
                <div class="col-md-6 registrasi-logo" data-aos="fade-right">
                    <img src="assets/img/Logo_ubhara.png" alt="Logo Kampus">
                </div>
            <!-- Form registrasi di kanan -->
            <div class="col-md-6 registrasi-form" data-aos="fade-left">
                <h3 class="text-center mb-4">Registrasi</h3>

                <!-- Tabs -->
                <ul class="nav nav-tabs mb-3" id="registerTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="data-diri-tab" data-bs-toggle="tab" data-bs-target="#data-diri" type="button" role="tab">
                            Data Diri
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="data-akademik-tab" data-bs-toggle="tab" data-bs-target="#data-akademik" type="button" role="tab" >
                            Data Akademik
                        </button>
                    </li>
                </ul>

                <form action="" method="POST">
                    <div class="tab-content" id="registerTabsContent">
                        <!-- Tab Data Diri -->
                        <div class="tab-pane fade show active" id="data-diri" role="tabpanel">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" id="nama" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="username" class="form-label">Email</label>
                                <input type="email" name="email" id="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" name="password" id="password" class="form-control" required>
                            </div>
                        </div>

                        <!-- Tab Data Akademik -->
                        <div class="tab-pane fade" id="data-akademik" role="tabpanel">
                            <div class="mb-3">
                                <label for="npm" class="form-label">NPM</label>
                                <input type="text" name="npm" id="npm" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="jurusan" class="form-label">Jurusan</label>
                                <select name="jurusan" id="jurusan" class="form-select" required>
                                    <option value="">-- Pilih Jurusan --</option>
                                    <option value="Informatika">Informatika</option>
                                    <option value="Sistem Informasi">Sistem Informasi</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="angkatan" class="form-label">Angkatan</label>
                                <input type="number" name="angkatan" id="angkatan" class="form-control" placeholder="Contoh: 2022" required>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Daftar -->
                    <div class="d-grid mt-3">
                        <button type="submit" name="register" class="btn btn-success">Daftar</button>
                    </div>
                </form>

                <p class="mt-3 text-center">Sudah punya akun? <a href="login.php">Login</a></p>
            </div>
            </div>
            <div class="copyright text-center my-auto mt-3">
                 <span>Copyright &copy; Cindy Aditia</span>
            </div>
        </div>
    </div>
    
    <script>
        AOS.init();
    </script>
</body>
</html>
