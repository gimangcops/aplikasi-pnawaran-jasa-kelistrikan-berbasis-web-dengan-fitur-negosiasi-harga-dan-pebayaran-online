<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>PT Cahaya Fitri Mandiri Energi</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- <link rel="manifest" href="site.webmanifest"> --}}
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('foto') }}/logo.jpg">

    <!-- CSS here -->
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/gijgo.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/slicknav.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/animate.min.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/magnific-popup.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/themify-icons.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/slick.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/nice-select.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/style.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/responsive.css">

    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <!-- Tambahkan ini di <head> -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">


</head>

<style>
    @media (max-width: 991.98px) {
        .mobile_menu {
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            background: #fff;
            z-index: 999;
            display: none;
        }

        .mobile_menu.active {
            display: block;
        }

        .mobile_menu ul {
            list-style: none;
            margin: 0;
            padding: 5px 15px;
            text-align: left;
        }

        .mobile_menu ul li {
            padding: 3px 0;
        }

        .mobile_menu ul li a {
            color: #000;
            text-decoration: none;
            display: block;
            font-size: 14px;
        }
    }


    .notification-wrapper {
        position: relative;
    }

    .notification-icon {
        position: relative;
        font-size: 18px;
        cursor: pointer;
    }

    .notification-badge {
        position: absolute;
        top: -6px;
        right: -10px;
        background: red;
        color: #fff;
        font-size: 11px;
        font-weight: bold;
        padding: 2px 6px;
        border-radius: 50%;
    }

    .notification-dropdown {
        position: absolute;
        top: 40px;
        right: 0;
        width: 320px;
        background: #fff;
        border-radius: 6px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, .15);
        display: none;
        z-index: 9999;
    }

    .notification-dropdown.show {
        display: block;
    }

    .notif-header {
        padding: 10px 15px;
        font-weight: bold;
        border-bottom: 1px solid #eee;
    }

    .notif-list {
        list-style: none;
        margin: 0;
        padding: 0;
        max-height: 350px;
        overflow-y: auto;
    }

    .notif-list li {
        padding: 10px 15px;
        border-bottom: 1px solid #f1f1f1;
        cursor: pointer;
    }

    .notif-list li.unread {
        background: #f5f7fa;
    }

    .notif-title {
        font-weight: 600;
        font-size: 14px;
    }

    .notif-body {
        font-size: 13px;
        color: #555;
    }

    .notif-time {
        font-size: 11px;
        color: #999;
    }

    .header-right {
        display: flex;
        align-items: center;
    }

    /* ICON LONCENG */
    .notification-icon {
        font-size: 20px;
        color: #000;
        padding: 6px;
    }

    .notification-icon:hover {
        color: #ff5a5f;
    }

    /* BADGE */
    .notification-badge {
        top: 0;
        right: 0;
        transform: translate(40%, -40%);
    }

    /* DROPDOWN POSISI */
    .notification-dropdown {
        right: 0;
        top: 38px;
    }


    .notif-item {
        cursor: pointer;
    }

    .notif-item:hover {
        background: #f0f2f5;
    }


    /* MOBILE */
    @media (max-width: 991.98px) {
        .notification-dropdown {
            right: 40px;
            /* biar dropdown ke tengah */
            width: 280px;
        }

        .notification-icon {
            right: 40px;
        }
    }
</style>

<body>

    <!-- Preloader Start -->
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="preloader-circle"></div>
                <div class="preloader-img">
                    <img src="{{ asset('foto/logo.jpg') }}" alt="Logo">
                </div>
            </div>
        </div>
    </div>
    <!-- Preloader Start -->

    <header>
        <!-- Header Start -->
        <div class="header-area header-sticky">
            <div class="main-header">
                <div class="container">
                    <div class="header-flex d-flex align-items-center justify-content-between">

                        <!-- LOGO -->
                        <div class="logo m-0 p-0">
                            <a href="{{ url('/') }}">
                                <img src="{{ asset('foto/logo.jpg') }}" width="100" class="d-none d-lg-block">
                                <img src="{{ asset('foto/logo.jpg') }}" width="50" class="d-lg-none">
                            </a>
                        </div>

                        <!-- MENU DESKTOP -->
                        <nav class="main-menu d-none d-lg-block">
                            <ul id="navigation" class="d-flex gap-4 m-0 align-items-center">
                                <li><a href="{{ url('/') }}">Home</a></li>
                                <li><a href="{{ url('layanan') }}">Layanan</a></li>
                                <li><a href="{{ url('tentang') }}">Tentang</a></li>
                                <li><a href="{{ url('kontak') }}">Kontak</a></li>

                                @if (auth()->check())
                                    <li>
                                        <a href="#">Akun</a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('pengajuan/create') }}">Form Pengajuan</a></li>
                                            <li><a href="{{ url('riwayat') }}">Riwayat Pengajuan</a></li>
                                            <li><a href="{{ url('profile') }}">Edit Profil</a></li>
                                            <li><a href="{{ url('logout') }}">Logout</a></li>
                                        </ul>
                                    </li>
                                @else
                                    <li><a href="{{ url('register') }}">Daftar</a></li>
                                    <li><a href="{{ url('login') }}">Login</a></li>
                                @endif
                            </ul>
                        </nav>

                        <!-- HAMBURGER -->
                        <div class="header-right d-flex align-items-center gap-3">
                            <div class="mobile_menu d-block d-lg-none"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Header End -->
    </header>


    <main>

        @yield('content')

    </main>
    <footer>
        <!-- Footer Start-->
        <div class="footer-area black-bg footer-padding">
            <div class="container">
                <div class="row justify-content-between">
                    <!-- Logo & Social -->
                    <div class="col-md-4 mb-4">
                        <div class="footer-logo mb-3">
                            <a href="{{ url('/') }}"><img src="{{ asset('foto/logo.jpg') }}" alt="Logo"
                                    width="100"></a>
                        </div>
                        <div class="footer-social mb-2">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fas fa-globe"></i></a>
                            <a href="#"><i class="fab fa-behance"></i></a>
                        </div>
                        <p class="text-white small">
                            &copy;
                            <script>
                                document.write(new Date().getFullYear());
                            </script> All rights reserved
                        </p>
                    </div>

                    <!-- Contact Info -->
                    <div class="col-md-4 mb-4">
                        <h5 class="text-white fw-bold">Contact Us</h5>
                        <ul class="list-unstyled text-white">
                            <li>Phone: <a href="tel:081234567890" >0812-3456-7890</a></li>
                            <li>Email: <a href="mailto:info@cahayafitrimandiri.co.id"
                                    >info@cahayafitrimandiri.co.id</a></li>
                            <li>Address: Bengkong Nusantara, Kav. Harapan Jaya, Gg. Mandiri Blok A3 No. 23/25, Batam</li>
                        </ul>
                    </div>

                    <!-- Map -->
                    <div class="col-md-4 mb-4">
                        <h5 class="text-white fw-bold mb-2">Our Location</h5>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7978.048858602632!2d104.03523034554637!3d1.1430065587089027!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d989bb5f4ee38f%3A0xb4d2055e85c45aa1!2sBengkong%20Nusantara%2C%20kavling%20harapan%20jaya!5e0!3m2!1sid!2sid!4v1783151017674!5m2!1sid!2sid" width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer End-->
    </footer>


    <!-- JS here -->

    <!-- All JS Custom Plugins Link Here here -->
    <script src="{{ asset('frontend') }}/assets/js/vendor/modernizr-3.5.0.min.js"></script>

    <!-- Jquery, Popper, Bootstrap -->
    <script src="{{ asset('frontend') }}/assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="{{ asset('frontend') }}/assets/js/popper.min.js"></script>
    <script src="{{ asset('frontend') }}/assets/js/bootstrap.min.js"></script>
    <!-- Jquery Mobile Menu -->
    <script src="{{ asset('frontend') }}/assets/js/jquery.slicknav.min.js"></script>

    <!-- Jquery Slick , Owl-Carousel Plugins -->
    <script src="{{ asset('frontend') }}/assets/js/owl.carousel.min.js"></script>
    <script src="{{ asset('frontend') }}/assets/js/slick.min.js"></script>
    <!-- Date Picker -->
    <script src="{{ asset('frontend') }}/assets/js/gijgo.min.js"></script>
    <!-- One Page, Animated-HeadLin -->
    <script src="{{ asset('frontend') }}/assets/js/wow.min.js"></script>
    <script src="{{ asset('frontend') }}/assets/js/animated.headline.js"></script>
    <script src="{{ asset('frontend') }}/assets/js/jquery.magnific-popup.js"></script>

    <!-- Scrollup, nice-select, sticky -->
    <script src="{{ asset('frontend') }}/assets/js/jquery.scrollUp.min.js"></script>
    <script src="{{ asset('frontend') }}/assets/js/jquery.nice-select.min.js"></script>
    <script src="{{ asset('frontend') }}/assets/js/jquery.sticky.js"></script>

    <!-- contact js -->
    <script src="{{ asset('frontend') }}/assets/js/contact.js"></script>
    <script src="{{ asset('frontend') }}/assets/js/jquery.form.js"></script>
    <script src="{{ asset('frontend') }}/assets/js/jquery.validate.min.js"></script>
    <script src="{{ asset('frontend') }}/assets/js/mail-script.js"></script>
    <script src="{{ asset('frontend') }}/assets/js/jquery.ajaxchimp.min.js"></script>

    <!-- Jquery Plugins, main Jquery -->
    <script src="{{ asset('frontend') }}/assets/js/plugins.js"></script>
    <script src="{{ asset('frontend') }}/assets/js/main.js"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                showConfirmButton: true,
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: "{{ session('error') }}",
                showConfirmButton: true,
            });
        </script>
    @endif
    @if ($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal!',
                html: `{!! implode('<br>', $errors->all()) !!}`,
                showConfirmButton: true,
            });
        </script>
    @endif

    @yield('script')

</body>

</html>
