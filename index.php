<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>BSB City jurnal</title>
    <link rel="icon" href="img/logo (1).png" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />
    <style>
        /* Supaya judul section tidak tertutup navbar sticky saat menu diklik */
        section {
            scroll-margin-top: 70px;
        }

        /* Tema Dark */
        body.dark-theme {
            background-color: #212529;
            color: white;
        }

        body.dark-theme .navbar,
        body.dark-theme .profile {
            background-color: #343a40 !important;
        }

        body.dark-theme .navbar .nav-link,
        body.dark-theme .navbar .navbar-brand {
            color: white;
        }

        body.dark-theme .bg-dark-subtle {
            background-color: #343a40 !important;
        }

        body.dark-theme .card {
            background-color: #343a40;
            color: white;
        }

        body.dark-theme .card-footer {
            background-color: #495057;
            color: white;
        }

        body.dark-theme .table-light,
        body.dark-theme .table-light th,
        body.dark-theme .table-light td {
            background-color: #343a40;
            color: white;
        }

        body.dark-theme .text-dark,
        body.dark-theme .text-body-secondary {
            color: white !important;
        }

        body.dark-theme .text-white {
            color: white !important;
        }

        body.dark-theme footer {
            background-color: #343a40;
            color: white;
        }
    </style>
</head>

<body>
    <!-- nav begin -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">BSB City Jurnal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
                    <li class="nav-item">
                        <a class="nav-link" href="#">home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#article">article</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#gallery">galery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#schedule">schedule</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#profile">profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php" target="_blank">Login</a>
                    </li>
                </ul>

                <div class="d-flex gap-2 ms-lg-3">
                    <!-- Tombol Dark -->
                    <button id="darkMode" class="btn btn-dark" type="button">
                        <i class="bi bi-moon-stars-fill"></i>
                    </button>

                    <!-- Tombol Light -->
                    <button id="lightMode" class="btn btn-danger" type="button">
                        <i class="bi bi-sun-fill"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>
    <!-- nav end -->

    <!-- hero begin -->
    <section id="hero" class="text-center p-5 bg-dark-subtle text-sm-start">
        <div class="container">
            <div class="d-md-flex flex-sm-row-reverse align-items-center">
                <img src="img/bsbcty.png" class="img-fluid" width="300" alt="BSB City" />
                <div class="m-5">
                    <h1 class="fw-bold display-4">BSB City</h1>
                    <h4 class="lead display-6">BSB City
                        menjadi salah satu kawasan yang menarik untuk tempat tinggal, berbisnis, maupun berwisata di
                        Semarang.</h4>
                    <span id="tanggal"></span>
                    <span id="jam"></span>
                </div>
            </div>
        </div>
    </section>
    <!-- hero end -->

    <!-- article begin -->
    <section id="article" class="text-center p-5">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">Article</h1>
            <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
                <?php
                $sql = "SELECT * FROM article ORDER BY tanggal DESC";
                $hasil = $conn->query($sql);

                while ($row = $hasil->fetch_assoc()) {
                ?>
                    <!-- col begin -->
                    <div class="col">
                        <div class="card h-100">
                            <img src="img/<?= htmlspecialchars($row["gambar"]) ?>" class="card-img-top object-fit-cover"
                                style="height: 300px;" alt="<?= htmlspecialchars($row["judul"]) ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($row["judul"]) ?></h5>
                                <p class="card-text"><?= nl2br(htmlspecialchars($row["isi"])) ?></p>
                            </div>
                            <div class="card-footer">
                                <small class="text-body-secondary"><?= htmlspecialchars($row["tanggal"]) ?></small>
                            </div>
                        </div>
                    </div>
                    <!-- col end -->
                <?php
                }
                ?>
            </div>
        </div>
    </section>
    <!-- article end -->

    <!-- gallery begin -->
    <section id="gallery" class="text-center p-5 bg-dark-subtle">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">Galeri</h1>
            <div id="carouselExample" class="carousel slide">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="img/danau1.jpg" class="d-block w-100" alt="Danau">
                    </div>
                    <div class="carousel-item">
                        <img src="img/glf.jpeg" class="d-block w-100" alt="Golf">
                    </div>
                    <div class="carousel-item">
                        <img src="img/olive manor.jpg" class="d-block w-100" alt="Olive Manor">
                    </div>
                    <div class="carousel-item">
                        <img src="img/Black Eagle Golf.jpg" class="d-block w-100" alt="Black Eagle Golf">
                    </div>
                    <div class="carousel-item">
                        <img src="img/uptown.webp" class="d-block w-100" alt="Uptown">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExample"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>
    <!-- gallery end -->

    <!-- schedule begin -->
    <section id="schedule" class="text-center p-5">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">Jadwal Kuliah & Kegiatan Mahasiswa</h1>

            <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">
                <div class="col">
                    <div class="card border-primary h-100">
                        <div class="card-header text-white text-center py-1 bg-primary">
                            <small>Senin</small>
                        </div>
                        <div class="card-body d-flex justify-content-center align-items-center flex-column">
                            <h6 class="fw-bold">09:00 - 12:00</h6>
                            <p class="card-text">Logika Informatika<br>Ruang H.3.8</p>
                            <h6 class="fw-bold">14:10 - 15:50</h6>
                            <p class="card-text">Basis Data<br>Ruang H.5.4</p>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card border-success h-100">
                        <div class="card-header text-white text-center py-1 bg-success">
                            <small>Selasa</small>
                        </div>
                        <div class="card-body d-flex justify-content-center align-items-center flex-column">
                            <h6 class="fw-bold">07:00 - 09:30</h6>
                            <p class="card-text">SISTEM OPERASI<br>Ruang H.3.1</p>
                            <h6 class="fw-bold">12:30 - 15:00</h6>
                            <p class="card-text">REKAYASA PERANGKAT LUNAK<br>Ruang H.5.8</p>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card border-danger h-100">
                        <div class="card-header text-white text-center py-1 bg-danger">
                            <small>Rabu</small>
                        </div>
                        <div class="card-body d-flex justify-content-center align-items-center flex-column">
                            <h6 class="fw-bold">12:30 - 14:10</h6>
                            <p class="card-text">KRIPTOGRAFI<br>Ruang Kulino</p>
                            <h6 class="fw-bold">13:00 - 15:00</h6>
                            <p class="card-text">PEMROGRAMAN BERBASIS WEB<br>Ruang H.7.1</p>
                            <h6 class="fw-bold">16:20 - 18:00</h6>
                            <p class="card-text">BASIS DATA<br>Ruang D.3.M</p>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card border-warning h-100">
                        <div class="card-header text-white text-center py-1 bg-warning">
                            <small>Kamis</small>
                        </div>
                        <div class="card-body d-flex justify-content-center align-items-center flex-column">
                            <h6 class="fw-bold">09:00 - 10:30</h6>
                            <p class="card-text">Basis Data<br>Ruang H.3.4</p>
                            <h6 class="fw-bold">13:00 - 15:00</h6>
                            <p class="card-text">Dasar Pemrograman<br>Ruang H.3.1</p>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card border-info h-100">
                        <div class="card-header text-white text-center py-1 bg-info">
                            <small>Jumat</small>
                        </div>
                        <div class="card-body d-flex justify-content-center align-items-center flex-column">
                            <h6 class="fw-bold">09:00 - 10:30</h6>
                            <p class="card-text">Basis Data<br>Ruang H.3.4</p>
                            <h6 class="fw-bold">13:00 - 15:00</h6>
                            <p class="card-text">Dasar Pemrograman<br>Ruang H.3.1</p>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card border-secondary h-100">
                        <div class="card-header text-white text-center py-1 bg-secondary">
                            <small>Sabtu</small>
                        </div>
                        <div class="card-body d-flex justify-content-center align-items-center flex-column">
                            <h6 class="fw-bold">09:00 - 10:30</h6>
                            <p class="card-text">Basis Data<br>Ruang H.3.4</p>
                            <h6 class="fw-bold">13:00 - 15:00</h6>
                            <p class="card-text">Dasar Pemrograman<br>Ruang H.3.1</p>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card border-dark h-100">
                        <div class="card-header text-white text-center py-1 bg-dark">
                            <small>Minggu</small>
                        </div>
                        <div class="card-body d-flex justify-content-center align-items-center flex-column">
                            <h6 class="fw-bold">09:00 - 10:30</h6>
                            <p class="card-text">Basis Data<br>Ruang H.3.4</p>
                            <h6 class="fw-bold">13:00 - 15:00</h6>
                            <p class="card-text">Dasar Pemrograman<br>Ruang H.3.1</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- schedule end -->

    <!-- profile begin -->
    <section id="profile" class="profile p-5 bg-body-tertiary">
        <div class="container">
            <div class="row mb-3">
                <div class="col">
                    <h1 class="text-center display-6 fw-bold">Profile</h1>
                </div>
            </div>

            <div class="row justify-content-center align-items-center">
                <div class="col-8 col-md-4 text-center mb-3">
                    <img src="img/Rafi.jpeg" alt="Rafi" class="img-fluid rounded-circle w-50 shadow-lg">
                </div>

                <div class="col-12 col-md-7 col-xl-5">
                    <h3 class="text-center text-md-start">Mahardika Rafi</h3>
                    <table class="table table-borderless text-start">
                        <tbody>
                            <tr class="table-light">
                                <th scope="row" class="fw-bold">NIM</th>
                                <td>:</td>
                                <td>A11.2025.16605</td>
                            </tr>
                            <tr class="table-light">
                                <th scope="row" class="fw-bold">Major</th>
                                <td>:</td>
                                <td>Informatics Engineering</td>
                            </tr>
                            <tr class="table-light">
                                <th scope="row" class="fw-bold">Email</th>
                                <td>:</td>
                                <td>111202516605@mhs.dinus.ac.id</td>
                            </tr>
                            <tr class="table-light">
                                <th scope="row" class="fw-bold">Phone</th>
                                <td>:</td>
                                <td>+6285385063131</td>
                            </tr>
                            <tr class="table-light">
                                <th scope="row" class="fw-bold">Address</th>
                                <td>:</td>
                                <td>PERUM BSB GTB, KEC MIJEN, KOTA SEMARANG</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
    <!-- profile end -->

    <!-- footer begin -->
    <footer class="text-center p-5">
        <div>
            <a href="#"><i class="bi bi-instagram h2 p-2 text-dark"></i></a>
            <a href="#"><i class="bi bi-twitter h2 p-2 text-dark"></i></a>
            <a href="#"><i class="bi bi-whatsapp h2 p-2 text-dark"></i></a>
        </div>
        <div>Mahardika Rafi &copy; 2026</div>
    </footer>
    <!-- footer end -->

    <!-- Tombol Back to Top -->
    <button id="backToTop" class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3 d-none"
        title="Back to Top">
        <i class="bi bi-arrow-up"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

    <script>
        // Mengambil tombol Dark dan Light
        const darkMode = document.getElementById("darkMode");
        const lightMode = document.getElementById("lightMode");

        // Mengaktifkan tema Dark
        darkMode.addEventListener("click", function () {
            document.body.classList.add("dark-theme");
        });

        // Mengaktifkan tema Light
        lightMode.addEventListener("click", function () {
            document.body.classList.remove("dark-theme");
        });

        // Menampilkan tanggal dan jam
        function tampilWaktu() {
            const waktu = new Date();
            const dua = (n) => String(n).padStart(2, "0");

            const tanggal_full = waktu.getDate() + "/" + (waktu.getMonth() + 1) + "/" + waktu.getFullYear();
            const jam_full = dua(waktu.getHours()) + ":" + dua(waktu.getMinutes()) + ":" + dua(waktu.getSeconds());

            document.getElementById("tanggal").innerHTML = tanggal_full;
            document.getElementById("jam").innerHTML = jam_full;
        }
        tampilWaktu();
        setInterval(tampilWaktu, 1000);

        // Tombol Back to Top
        const backToTop = document.getElementById("backToTop");

        window.addEventListener("scroll", function () {
            if (window.scrollY > 300) {
                backToTop.classList.remove("d-none");
                backToTop.classList.add("d-block");
            } else {
                backToTop.classList.remove("d-block");
                backToTop.classList.add("d-none");
            }
        });

        backToTop.addEventListener("click", function () {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
    </script>
</body>

</html>
