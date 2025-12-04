<?php
session_start();
include "config/db.php"; // Koneksi database

$error = ""; // Inisialisasi variabel error

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        if (password_verify($password, $data['password'])) {
            $_SESSION['id_user'] = $data['id_user'];
            $_SESSION['nama'] = $data['nama']; // Tambahkan nama ke session
            $_SESSION['role'] = $data['role']; // admin atau user
            
            if ($data['role'] == "kemahasiswaan") {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: user/dashboard.php");
            }
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email tidak ditemukan!";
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
        .login-container {
            background: white;
            color: black;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.2);
        }
        .login-logo {
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-logo img {
            max-width: 200px;
        }
        .login-form {
            padding: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 login-container d-flex">
                <!-- Logo di kiri -->
                <div class="col-md-6 login-logo" data-aos="fade-right">
                    <img src="assets/img/Logo_ubhara.png" alt="Logo Kampus">
                </div>
                <!-- Form login di kanan -->
                <div class="col-md-6 login-form" data-aos="fade-left">
                    <h3 class="text-center">Login</h3>
                    <!-- Tampilkan alert jika ada error -->
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
                    </form>
                    <p class="mt-3 text-center">Belum punya akun? <a href="register.php">Daftar</a></p>
                </div>
            </div>
            <div class="copyright text-center my-auto mt-3">
                 <span>Copyright &copy; Cindy Aditia</span>
            </div>
        </div>
    </div>
    
    <script>
        AOS.init();

        // Menghilangkan alert secara otomatis setelah 5 detik dengan transisi halus
           setTimeout(() => {
                    const alertElement = document.querySelector('.alert');
                    if (alertElement) {
                        alertElement.classList.add('fade-out');
                        setTimeout(() => {
                            alertElement.remove(); // Hapus elemen dari DOM setelah animasi selesai
                        }, 500); // Waktu harus sesuai dengan durasi transition di CSS
                    }
                }, 1500);


    </script>
</body>
</html>
