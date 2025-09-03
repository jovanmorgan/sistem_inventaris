<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>KANTOR DINAS DUKCAPIL</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="../../assets/img/logo_dukcapil.png" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="prekoneksiect" href="https://fonts.googleapis.com">
    <link rel="prekoneksiect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->


    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="index.html" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            <h2 class="m-0 text-primary"><img src="../../assets/img/logo_dukcapil.png" width="35px"
                    style="margin-right: 10px; margin-bottom: 10px;" alt="">KANTOR DINAS DUKCAPIL</h2>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="#home" class="nav-item nav-link active">Home</a>
                <a href="#tentang" class="nav-item nav-link">Tentang Kantor</a>
                <a href="#kontak" class="nav-item nav-link">Kontak</a>
            </div>
            <a href="../../berlangganan/login" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block">Login<i
                    class="fa fa-arrow-right ms-3"></i></a>
        </div>
    </nav>
    <!-- Navbar End -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Ambil semua link di navbar
            let navLinks = document.querySelectorAll(".navbar-nav .nav-link");

            function onScroll() {
                let scrollPosition = window.scrollY;

                navLinks.forEach(link => {
                    let section = document.querySelector(link.getAttribute("href"));
                    if (section) {
                        let sectionTop = section.offsetTop - 100; // Offset untuk navbar
                        let sectionHeight = section.offsetHeight;

                        if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                            navLinks.forEach(nav => nav.classList.remove("active"));
                            link.classList.add("active");
                        }
                    }
                });
            }

            // Jalankan saat pertama kali halaman dimuat
            onScroll();

            // Jalankan setiap kali pengguna menggulir
            window.addEventListener("scroll", onScroll);
        });
    </script>

    <!-- Carousel Start -->
    <div class="container-fluid p-0 mb-5" id="home">
        <div class="owl-carousel header-carousel position-relative">
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="../../assets/img/kantor_dukcapil.jpg" alt="">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
                    style="background: rgba(24, 29, 56, .7);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3 animated slideInDown">Pelayanan Publik</h5>
                                <h1 class="display-3 text-white animated slideInDown">Selamat Datang di KANTOR DINAS
                                    DUKCAPIL KOTA KUPANG</h1>
                                <p class="fs-5 text-white mb-4 pb-2">
                                    Kami berkomitmen memberikan pelayanan administrasi kependudukan yang profesional,
                                    cepat, dan transparan demi kenyamanan masyarakat Kota Kupang.
                                </p>
                                <a href="#tentang"
                                    class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Tentang Kami</a>
                                <a href="#kontak" class="btn btn-light py-md-3 px-md-5 animated slideInRight">Hubungi
                                    Kami</a>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->


    <!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-id-card text-primary mb-4"></i>
                            <h5 class="mb-3">Pembuatan KTP</h5>
                            <p>Layanan penerbitan Kartu Tanda Penduduk elektronik dengan proses yang mudah dan
                                transparan.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-baby text-primary mb-4"></i>
                            <h5 class="mb-3">Akta Kelahiran</h5>
                            <p>Pencatatan dan penerbitan akta kelahiran untuk setiap warga Kota Kupang.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-ring text-primary mb-4"></i>
                            <h5 class="mb-3">Akta Perkawinan</h5>
                            <p>Layanan pencatatan resmi perkawinan yang sah sesuai ketentuan peraturan
                                perundang-undangan.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-users text-primary mb-4"></i>
                            <h5 class="mb-3">Kartu Keluarga</h5>
                            <p>Penerbitan dan pembaruan Kartu Keluarga untuk kemudahan administrasi kependudukan.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Service End -->


    <!-- About Start -->
    <div class="container-xxl py-5" id="tentang">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                    <div class="position-relative h-100">
                        <img class="img-fluid position-absolute w-100 h-100" src="../../assets/img/kantor_dukcapil.jpg"
                            alt="KANTOR DINAS DUKCAPIL" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                    <h6 class="section-title bg-white text-start text-primary pe-3">Tentang Kami</h6>
                    <h1 class="mb-4">Selamat Datang di KANTOR DINAS DUKCAPIL KOTA KUPANG</h1>
                    <p class="mb-4">
                        Dinas Kependudukan dan Pencatatan Sipil (Dukcapil) Kota Kupang adalah instansi pemerintah yang
                        melayani penStafsan administrasi kependudukan, mulai dari KTP, Kartu Keluarga, hingga akta
                        pencatatan sipil.
                    </p>
                    <p class="mb-4">
                        Dengan semangat pelayanan prima, kami berkomitmen untuk memberikan kemudahan, kepastian, dan
                        kenyamanan bagi seluruh masyarakat Kota Kupang dalam menStafs dokumen kependudukan.
                    </p>

                    <div class="row gy-2 gx-4 mb-4">
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Pelayanan Cepat &
                                Transparan</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Penerbitan Dokumen Resmi
                            </p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>SDM Profesional & Ramah
                            </p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Fasilitas Pelayanan
                                Nyaman</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Komitmen Inovasi Digital
                            </p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Pengaduan & Konsultasi
                                Mudah</p>
                        </div>
                    </div>
                    <a class="btn btn-primary py-3 px-5 mt-2" href="">Selengkapnya</a>

                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- Contact Start -->
    <div class="container-xxl py-5" id="kontak">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Kontak Kami</h6>
                <h1 class="mb-5">Hubungi KANTOR DINAS DUKCAPIL KOTA KUPANG</h1>
            </div>
            <div class="row g-4">
                <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <h5>Informasi Kontak</h5>
                    <p class="mb-4">
                        Untuk pelayanan administrasi kependudukan, pencatatan sipil, maupun informasi
                        terkait layanan Dukcapil, silakan hubungi kami melalui alamat, telepon, atau email
                        resmi di bawah ini. Kami siap melayani Anda dengan sepenuh hati.
                    </p>
                    <div class="d-flex align-items-center mb-3">
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0 bg-primary"
                            style="width: 50px; height: 50px;">
                            <i class="fa fa-map-marker-alt text-white"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="text-primary">Alamat</h5>
                            <p class="mb-0">Jl. Frans Seda No. 27, Kel. Airnona, Kec. Oebobo, Kota Kupang, Nusa Tenggara
                                Timur</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0 bg-primary"
                            style="width: 50px; height: 50px;">
                            <i class="fa fa-phone-alt text-white"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="text-primary">Telepon</h5>
                            <p class="mb-0">(0380) 833395</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0 bg-primary"
                            style="width: 50px; height: 50px;">
                            <i class="fa fa-envelope-open text-white"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="text-primary">Email</h5>
                            <p class="mb-0">dukcapil.kotakupang@dukcapil.go.id</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <iframe class="position-relative rounded w-100 h-100"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d62838.0246575193!2d123.53110354863276!3d-10.150016299999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2c569ccf9dfb6e07%3A0x15fcdda34eac61cf!2sDinas%20Kependudukan%20Dan%20Pencatatan%20Sipil%20Kota%20Kupang!5e0!3m2!1sid!2sid!4v1756789551772!5m2!1sid!2sid"
                        frameborder="0" style="min-height: 300px; border:0;" allowfullscreen="" aria-hidden="false"
                        tabindex="0"></iframe>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->


    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light footer mt-5 pt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-6 col-md-6">
                    <h5 class="text-white mb-4">Tentang Kami</h5>
                    <p>
                        Dinas Kependudukan dan Pencatatan Sipil Kota Kupang melayani masyarakat dalam bidang
                        administrasi kependudukan dan pencatatan sipil dengan profesional, transparan, dan akuntabel.
                    </p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-4">Kontak Cepat</h5>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Jl. Frans Seda No. 27, Kota Kupang</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>(0380) 833395</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>dukcapil.kotakupang@dukcapil.go.id</p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-4">Ikuti Kami</h5>
                    <div class="d-flex pt-2">
                        <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-instagram"></i></a>
                        <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid copyright">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    &copy; 2025 <a href="#">Dinas Dukcapil Kota Kupang</a>, All Right Reserved.
                </div>
                <div class="col-md-6 text-center text-md-end">
                    Designed & Developed by <a href="#">Tim IT Dukcapil Kupang</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>