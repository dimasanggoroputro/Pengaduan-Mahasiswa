<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Animasi -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root{
            --primary: #50c878;
            --secondary: #2e8b57;
        }
        /* Global */
        html {
            scroll-behavior: smooth;
        }
        body {
            font-family: 'Poppins', sans-serif;
        }
        
        /* Navbar */
        .navbar {
            color: white;
            padding: 10px 0;
            transition: background 0.3s;
        }
        .navbar.scrolled {
            background:var(--secondary);
        }
        .navbar img {
            max-width: 50px;
        }

        /* Hero Section */
        .hero {
            background: url('assets/img/Hero.png') no-repeat center center/cover;
            height: 100vh;
            display: flex;
            align-items: center;
            text-align: center;
            color: white;
            position: relative;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
        }
        .hero p {
            font-size: 1.3rem;
        }
        .btn-hero {
            background:var(--primary);
            border: none;
            padding: 10px 25px;
            font-size: 20px;
            border-radius: 50px;
            transition: 0.3s;
        }
        .btn-hero:hover {
            background: var(--secondary);
        }

        /* Section */
        .section-title {
            font-size: 30px;
            font-weight: bold;
            text-transform: uppercase;
            color: var(--secondary);
            text-align: center;
            margin-bottom: 40px;
        }

        /* Banner */
        .banner-img {
            max-height: 350px; /* Ubah sesuai keinginan */
            object-fit: cover;
        }


        /* Card Box */
        .icon-box {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        border-radius: 50%;
        }
        .card:hover {
            transform: translateY(-5px);
            transition: 0.3s ease-in-out;
        }

        .layanan-item {
            text-align: center;
            max-width: 280px;
            transition: transform 0.3s ease, opacity 0.3s ease;
        }
        .layanan-item:hover {
            transform: scale(1.05);
            opacity: 0.9;
        }



        /* Footer */
        footer {
            background: #0d1b2a;
            color: white;
            text-align: center;
            padding: 20px 0;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top text-light">
        <div class="container">
            <img src="assets/img/Logo_ubhara.png" alt="">
            <div class="navbar-brand fw-bold ms-2">Pengaduan Layanan Mahasiswa</div>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#cara-kerja">Cara Kerja</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
                    <div class="">
                        <a href="login.php" class="btn btn-outline-light me-2">Login</a>
                        <a href="register.php" class="btn btn-light">Daftar</a>
                    </div>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1 data-aos="fade-up">Sampaikan Aspirasi Anda</h1>
            <p data-aos="fade-up" data-aos-delay="200">Sistem Pengaduan Mahasiswa untuk lingkungan kampus yang lebih baik.</p>
            <a href="login.php" class="btn btn-hero mt-4" data-aos="fade-up" data-aos-delay="400">Ajukan Pengaduan</a>
        </div>
    </section>

    <!-- Banner Carousel -->
    <div class="container mt-4">
        <div id="bannerCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="assets/img/Banner/Banner 1.png" class="d-block w-100 rounded banner-img" alt="Banner 1">
                </div>
                <div class="carousel-item">
                    <img src="assets/img/Banner/Banner 2.png" class="d-block w-100 rounded banner-img" alt="Banner 2">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
            </button>
        </div>
    </div>


    <!-- Cara Kerja -->
    <section id="cara-kerja" class="py-5 bg-light">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="fw-bold">Cara Kerja Pengaduan</h2>
                    <p class="text-muted">Proses pengaduan layanan mahasiswa yang mudah dan transparan.</p>
                </div>

                <div class="row g-4">
                    <!-- Step 1 -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm text-center p-4 h-100">
                            <div class="card-body">
                                <div class="icon-box bg-primary text-white mb-3 mx-auto">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </div>
                                <h5 class="card-title">1. Buat Pengaduan</h5>
                                <p class="card-text text-muted">Mahasiswa mengisi formulir pengaduan dengan detail masalah yang dialami.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm text-center p-4 h-100">
                            <div class="card-body">
                                <div class="icon-box bg-warning text-white mb-3 mx-auto">
                                    <i class="fa-solid fa-hourglass-half"></i>
                                </div>
                                <h5 class="card-title">2. Pengaduan Diproses</h5>
                                <p class="card-text text-muted">Pengaduan akan diperiksa oleh admin dan diteruskan ke pihak terkait.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm text-center p-4 h-100">
                            <div class="card-body">
                                <div class="icon-box bg-success text-white mb-3 mx-auto">
                                    <i class="fa-solid fa-check-circle"></i>
                                </div>
                                <h5 class="card-title">3. Pengaduan Selesai</h5>
                                <p class="card-text text-muted">Mahasiswa akan mendapatkan notifikasi setelah pengaduan terselesaikan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
     </section>

  
    <!-- Tentang Layanan -->
    <section class="py-5 bg-light" id="tentang">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Tentang Layanan</h2>
                <p class="text-muted">Sistem Pengaduan Mahasiswa untuk mempermudah penyampaian keluhan dengan transparansi yang lebih baik.</p>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-center gap-4 align-items-center">
                <!-- Item 1 -->
                <div class="layanan-item">
                    <i class="fas fa-comments fa-3x text-primary mb-3"></i>
                    <h4 class="fw-bold">Mudah Digunakan</h4>
                    <p class="text-muted">Ajukan pengaduan kapan saja dengan proses yang cepat dan simpel.</p>
                </div>

                <!-- Item 2 -->
                <div class="layanan-item">
                    <i class="fas fa-shield-alt fa-3x text-success mb-3"></i>
                    <h4 class="fw-bold">Aman & Terpercaya</h4>
                    <p class="text-muted">Data pengguna aman dan hanya dapat diakses oleh pihak berwenang.</p>
                </div>

                <!-- Item 3 -->
                <div class="layanan-item">
                    <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                    <h4 class="fw-bold">Respon Cepat</h4>
                    <p class="text-muted">Tim admin siap menanggapi pengaduan dengan cepat dan transparan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Kontak -->
    <section id="kontak" class="py-5 " style="background-color: #f2f2f2;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Hubungi Kami</h2>
                <p class="text-muted">Punya pertanyaan atau keluhan? Jangan ragu untuk menghubungi kami!</p>
            </div>
            <div class="row">

                <!-- Form Kontak -->
                <div class="col-md-7 mb-4">
                    <form class="bg-white p-4 shadow-sm rounded">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="name" placeholder="Masukkan nama Anda">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" placeholder="Masukkan email Anda">
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Pesan</label>
                            <textarea class="form-control" id="message" rows="4" placeholder="Tulis pesan Anda"></textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Kirim Pesan</button>
                    </form>
                </div>

                <!-- Informasi Kontak -->
                <div class="col-md-5">
                    <div class="mb-4 d-flex align-items-center">
                        <i class="fas fa-map-marker-alt fa-xl text-primary"></i>
                        <p class="ms-3 mb-0">Jl. Raya Perjuangan No.81, RT.003/RW.002, Marga Mulya, Kec. Bekasi Utara, Kota Bks, Jawa Barat 17143</p>
                    </div>
                    <div class="mb-4 d-flex align-items-center">
                        <i class="fas fa-envelope fa-xl text-success"></i>
                        <p class="ms-3 mb-0">support@ubharapengaduan.ac.id</p>
                    </div>
                    <div class="mb-4 d-flex align-items-center">
                        <i class="fas fa-phone fa-xl text-warning"></i>
                        <p class="ms-3 mb-0">+62 812 3456 7890</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-light py-4" style="background-color:  #2e8b57;">
        <div class="container">
            <div class="row">
                <!-- Logo & Deskripsi -->
                <div class="col-md-4 text-start">
                    <img src="assets/img/Logo_ubhara.png" alt="Logo" class="mb-3" style="max-width: 100px;">
                    <h4 class="fw-bold">Universitas Bhayangkara</h4>
                    <p class="text-white">Sistem Pengaduan Layanan Mahasiswa untuk mempermudah dalam menyampaikan keluhan.</p>
                </div>

                <!-- Navigasi Cepat -->
                <div class="col-md-4">
                    <h5 class="fw-bold">Navigasi</h5>
                    <ul class="list-unstyled">
                        <li><a href="#hero" class="text-light text-decoration-none">Beranda</a></li>
                        <li><a href="#tentang" class="text-light text-decoration-none">Tentang</a></li>
                        <li><a href="#kontak" class="text-light text-decoration-none">Kontak</a></li>
                    </ul>
                </div>

                <!-- Sosial Media -->
                <div class="col-md-4">
                    <h5 class="fw-bold">Ikuti Kami</h5>
                    <a href="#" class="text-light me-3"><i class="fab fa-facebook fa-xl"></i></a>
                    <a href="#" class="text-light me-3"><i class="fab fa-twitter fa-xl"></i></a>
                    <a href="#" class="text-light me-3"><i class="fab fa-instagram fa-xl"></i></a>
                </div>
            </div>

            <!-- Copyright -->
            <hr class="bg-light">
            <div class="text-center text-white">
                <p class="mb-0">&copy; 2025 All rights reserved.</p>
            </div>
        </div>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init();
        window.addEventListener("scroll", function() {
            document.querySelector(".navbar").classList.toggle("scrolled", window.scrollY > 50);
        });

                        // Inisialisasi Carousel Bootstrap
         var myCarousel = document.querySelector('#bannerCarousel');
         var carousel = new bootstrap.Carousel(myCarousel, {
          interval: 5000, // Ganti banner setiap 5 detik
          pause: "hover" // Berhenti saat user menghover
      });

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener("click", function (e) {
            e.preventDefault();

            const target = document.querySelector(this.getAttribute("href"));
            const offset = 80; // Sesuaikan tinggi navbar
            const targetPosition = target.offsetTop - offset;

            window.scrollTo({
                top: targetPosition,
                behavior: "smooth"
            });
        });
    });

    </script>
</body>
</html>
