<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Han-Sang (ฮันซัง - 한상) Restaurant - ร้านอาหารเกาหลี')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Mobile Responsive CSS -->
    <link rel="stylesheet" href="{{ asset('css/mobile.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        * {
            font-family: 'Prompt', sans-serif;
        }

        :root {
            --primary-color: #c62828;
            /* แดงหลัก */
            --secondary-color: #8b0000;
            /* แดงเข้ม */
            --accent-color: #ffd54f;
            /* เหลืองทอง */
            --dark-color: #1a1a1a;
            --light-color: #f8f9fa;
        }

        body {
            overflow-x: hidden;
            background-color: #fafafa;
        }

        /* --- Navbar Styles (แบบใหม่ Luxury) --- */
        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            padding: 0.8rem 0;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .navbar.scrolled {
            padding: 0.5rem 0;
            background: rgba(198, 40, 40, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 6px 30px rgba(0, 0, 0, 0.2);
        }

        .navbar-brand {
            font-size: 1.6rem;
            font-weight: 800;
            color: white !important;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            letter-spacing: 0.5px;
        }

        .navbar-brand i {
            font-size: 1.8rem;
            color: var(--accent-color);
            margin-right: 10px;
            filter: drop-shadow(0 2px 2px rgba(0, 0, 0, 0.3));
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            font-size: 0.95rem;
            margin: 0 0.8rem;
            padding: 0.5rem 0;
            position: relative;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: var(--accent-color);
            transition: width 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            border-radius: 2px;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--accent-color) !important;
            text-shadow: 0 0 10px rgba(255, 213, 79, 0.5);
        }

        /* --- Cart Icon Styles --- */
        .cart-nav-item {
            position: relative;
            margin-left: 10px;
        }

        .cart-icon-wrapper {
            background: rgba(255, 255, 255, 0.15);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
        }

        .cart-nav-item:hover .cart-icon-wrapper {
            background: var(--accent-color);
            transform: scale(1.1);
        }

        .cart-nav-item:hover .cart-icon-wrapper i {
            color: var(--dark-color);
        }

        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--accent-color);
            color: var(--primary-color);
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 800;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            border: 2px solid var(--primary-color);
            animation: pulse 2s infinite;
        }

        /* --- Button Styles (แก้ให้เป็นสีแดง) --- */
        /* บังคับใช้สีแดงทับสีฟ้าของ Bootstrap ด้วย !important */
        .btn-primary {
            background-color: var(--primary-color) !important;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%) !important;
            border: none !important;
            padding: 0.8rem 2rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(198, 40, 40, 0.3);
            color: white !important;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(198, 40, 40, 0.4);
            filter: brightness(1.1);
        }

        .btn-outline-primary {
            color: var(--primary-color) !important;
            border: 2px solid var(--primary-color) !important;
            padding: 0.8rem 2rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            background: transparent;
        }

        .btn-outline-primary:hover {
            background: var(--primary-color) !important;
            color: white !important;
            transform: translateY(-2px);
        }

        /* Login Button in Navbar */
        .btn-login-nav {
            border: 2px solid rgba(255, 255, 255, 0.8);
            color: white;
            border-radius: 30px;
            padding: 0.4rem 1.5rem;
            font-weight: 600;
            transition: 0.3s;
            margin-left: 15px;
        }

        .btn-login-nav:hover {
            background: white;
            color: var(--primary-color);
            border-color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        /* --- User Dropdown --- */
        .user-dropdown .dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(0, 0, 0, 0.1);
            padding: 5px 15px 5px 5px;
            border-radius: 30px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: 0.3s;
        }

        .user-dropdown .dropdown-toggle:hover {
            background: rgba(0, 0, 0, 0.2);
        }

        .user-avatar-small {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid white;
        }

        /* --- Card Styles --- */
        .card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .card-img-top {
            height: 250px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .card:hover .card-img-top {
            transform: scale(1.1);
        }

        /* --- Footer --- */
        .footer {
            background: linear-gradient(135deg, var(--dark-color) 0%, #2c2c2c 100%);
            color: white;
            padding: 3rem 0 1rem;
            margin-top: 5rem;
        }

        .footer h5 {
            color: var(--accent-color);
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .footer a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer a:hover {
            color: var(--accent-color);
            padding-left: 5px;
        }

        .social-links a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            margin: 0 0.3rem;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: var(--primary-color);
            transform: translateY(-3px);
        }

        /* --- Loading Animation --- */
        .page-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: white;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.5s, visibility 0.5s;
        }

        .page-loader.fade-out {
            opacity: 0;
            visibility: hidden;
        }

        .loader {
            width: 50px;
            height: 50px;
            border: 5px solid var(--light-color);
            border-top: 5px solid var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--secondary-color);
        }

        /* --- Table Active Banner Style (NEW) --- */
        .table-active-bar {
            background-color: #e3f2fd;
            color: #084298;
            padding: 0.6rem 0;
            border-bottom: 1px solid #b6d4fe;
            position: relative;
            z-index: 10;
        }

        .btn-cancel-table {
            background-color: #fff;
            color: #dc3545;
            border: 1px solid #dc3545;
            border-radius: 50px;
            padding: 0.2rem 1rem;
            font-size: 0.85rem;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
        }

        .btn-cancel-table:hover {
            background-color: #dc3545;
            color: #fff;
            box-shadow: 0 2px 5px rgba(220, 53, 69, 0.3);
        }
    </style>

    @yield('styles')
</head>

<body>
    <div class="page-loader" id="pageLoader">
        <div class="loader"></div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-utensils"></i>
                <span>Han-Sang Restaurant</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                            href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('menu.*') ? 'active' : '' }}"
                            href="{{ route('menu.index') }}">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                            href="{{ route('about') }}">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                            href="{{ route('contact') }}">Contact</a>
                    </li>

                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}"
                                href="{{ route('orders.my-orders') }}">My Orders</a>
                        </li>
                    @endauth

                    <li class="nav-item cart-nav-item">
                        <a class="nav-link p-0" href="{{ route('cart.index') }}">
                            <div class="cart-icon-wrapper">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <span class="cart-badge" id="cartCount">{{ count(session()->get('cart', [])) }}</span>
                        </a>
                    </li>

                    @guest
                        <li class="nav-item">
                            <a class="btn-login-nav text-decoration-none" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i> เข้าสู่ระบบ
                            </a>
                        </li>
                    @else
                        <li class="nav-item dropdown user-dropdown ms-3">
                            <a class="nav-link dropdown-toggle p-0" href="#" role="button" data-bs-toggle="dropdown">
                                <img src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=ffd54f&color=c62828' }}"
                                    class="user-avatar-small" alt="User">
                                <span class="text-white small fw-bold">{{ Str::limit(Auth::user()->name, 10) }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2"
                                style="border-radius: 15px; overflow: hidden;">
                                <li>
                                    <div class="px-3 py-2 bg-light border-bottom">
                                        <small class="text-muted d-block">Signed in as</small>
                                        <strong class="text-dark">{{ Auth::user()->email }}</strong>
                                    </div>
                                </li>
                                <li><a class="dropdown-item py-2" href="{{ url('/profile') }}"><i
                                            class="fas fa-user me-2 text-primary"></i> Profile</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('orders.my-orders') }}"><i
                                            class="fas fa-history me-2 text-primary"></i> Order History</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 text-danger" href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    @if (session('table_number'))
        <div class="table-active-bar">
            <div class="container d-flex justify-content-center align-items-center gap-3">
                <div class="d-flex align-items-center">
                    <i class="fas fa-table me-2"></i>
                    <span>คุณกำลังสั่งอาหารที่โต๊ะ: <span
                            class="fw-bold fs-5">{{ session('table_number') }}</span></span>
                </div>
                <form action="{{ route('qr.clear-table') }}" method="POST" class="d-inline m-0">
                    @csrf
                    <button type="submit" class="btn-cancel-table">
                        <i class="fas fa-times"></i> ยกเลิก
                    </button>
                </form>
            </div>
        </div>
    @endif

    <main>
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show m-3 shadow-sm" role="alert"
                style="border-radius: 15px; border: none; border-left: 5px solid #2ecc71;">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-success bg-opacity-10 p-2 me-3">
                        <i class="fas fa-check-circle text-success fs-4"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold text-success">Success!</h6>
                        <p class="mb-0 text-muted small">{{ session('success') }}</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show m-3 shadow-sm" role="alert"
                style="border-radius: 15px; border: none; border-left: 5px solid #e74c3c;">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-danger bg-opacity-10 p-2 me-3">
                        <i class="fas fa-exclamation-circle text-danger fs-4"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold text-danger">Error!</h6>
                        <p class="mb-0 text-muted small">{{ session('error') }}</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4" data-aos="fade-up">
                    <h5><i class="fas fa-utensils me-2"></i>Han-Sang Restaurant</h5>
                    <p class="text-white-50">ร้านอาหารเกาหลีต้นตำรับ
                        มอบความอร่อยและประสบการณ์การรับประทานอาหารที่ยอดเยี่ยม ด้วยวัตถุดิบคุณภาพนำเข้าจากเกาหลี</p>
                    <div class="social-links mt-4">
                        <a href="https://www.facebook.com/thanatorn.kwanchuay.2025"><i
                                class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/seongmnn_/"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-line"></i></a>
                        <a href="#"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('home') }}"><i
                                    class="fas fa-chevron-right me-2 text-warning small"></i>หน้าแรก</a></li>
                        <li class="mb-2"><a href="{{ route('menu.index') }}"><i
                                    class="fas fa-chevron-right me-2 text-warning small"></i>เมนูอาหาร</a></li>
                        <li class="mb-2"><a href="{{ route('about') }}"><i
                                    class="fas fa-chevron-right me-2 text-warning small"></i>เกี่ยวกับเรา</a></li>
                        <li class="mb-2"><a href="{{ route('contact') }}"><i
                                    class="fas fa-chevron-right me-2 text-warning small"></i>ติดต่อเรา</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <h5>Contact Info</h5>
                    <ul class="list-unstyled text-white-50">
                        <li class="mb-3 d-flex"><i
                                class="fas fa-map-marker-alt me-3 mt-1 text-warning"></i><span>หมู่บ้านในสวน(บ้านโครงการใหม่)
                                เลขที่ 95 ม.3 ต.พุนพิน อ.พุนพิน จ.สุราษฎร์ธานี 84130</span></li>
                        <li class="mb-3"><i class="fas fa-phone me-3 text-warning"></i>082-123-4348</li>
                        <li class="mb-3"><i
                                class="fas fa-envelope me-3 text-warning"></i>wednesday.officialx@gmail.com</li>
                        <li class="mb-3"><i class="fas fa-clock me-3 text-warning"></i>เปิดทุกวัน 11:00 - 22:00 น.
                        </li>
                    </ul>
                </div>
            </div>
            <hr style="border-color: rgba(255,255,255,0.1);">
            <div class="text-center py-3 text-white-50">
                <small>&copy; 2026 Han-Sang (ฮันซัง - 한상) Restaurant. All rights reserved.</small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        AOS.init({
            duration: 1000,
            once: true
        });

        window.addEventListener('load', function() {
            setTimeout(() => {
                document.getElementById('pageLoader').classList.add('fade-out');
            }, 500);
        });

        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('mainNav');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function updateCartCount() {
            $.get('/cart/count', function(data) {
                $('#cartCount').text(data.count);
            });
        }
    </script>

    @yield('scripts')
</body>

</html>
