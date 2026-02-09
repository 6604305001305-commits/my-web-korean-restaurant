@extends('layouts.app')

@section('title', 'Han-Sang (ฮันซัง - 한상) Restaurant - ร้านอาหารเกาหลีต้นตำรับ')

@section('styles')
    <style>
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
                url('https://images.unsplash.com/photo-1580554530778-ca36943938b2?w=1920') center/cover;
            height: 90vh;
            display: flex;
            align-items: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at center, transparent 0%, rgba(0, 0, 0, 0.3) 100%);
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 700;
            text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.5);
            margin-bottom: 1.5rem;
            animation: fadeInUp 1s ease-out;
        }

        .hero-subtitle {
            font-size: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            margin-bottom: 2rem;
            animation: fadeInUp 1s ease-out 0.2s both;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-buttons {
            animation: fadeInUp 1s ease-out 0.4s both;
        }

        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .category-card {
            position: relative;
            height: 200px;
            border-radius: 20px;
            overflow: hidden;
            cursor: pointer;
        }

        .category-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, transparent 0%, rgba(0, 0, 0, 0.7) 100%);
            z-index: 1;
        }

        .category-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .category-card:hover img {
            transform: scale(1.2);
        }

        .category-card-content {
            position: absolute;
            bottom: 20px;
            left: 20px;
            right: 20px;
            z-index: 2;
            color: white;
        }

        .category-card-title {
            font-size: 1.5rem;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .menu-item-card {
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            height: 100%;
        }

        .menu-item-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            z-index: 2;
        }

        .badge-spicy {
            background: linear-gradient(135deg, #ff6b6b 0%, #c92a2a 100%);
            animation: pulse 2s infinite;
        }

        .badge-popular {
            background: linear-gradient(135deg, #ffd93d 0%, #ff9800 100%);
            color: #000;
        }

        .price-tag {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .features-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 5rem 0;
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            margin: 0 auto 1.5rem;
            box-shadow: 0 10px 30px rgba(198, 40, 40, 0.3);
            transition: all 0.3s ease;
        }

        .feature-icon:hover {
            transform: translateY(-10px) rotate(5deg);
            box-shadow: 0 15px 40px rgba(198, 40, 40, 0.4);
        }

        /* --- Admin Floating Button --- */
        .admin-float-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 9999;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2c3e50 0%, #000000 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .admin-float-btn:hover {
            transform: scale(1.1) rotate(360deg);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.5);
            background: linear-gradient(135deg, #c0392b 0%, #8e44ad 100%);
        }

        .admin-float-btn i {
            font-size: 1.5rem;
        }
    </style>
@endsection

@section('content')
    <div class="admin-float-btn" onclick="checkAdminAccess()" title="Admin Panel">
        <i class="fas fa-user-shield"></i>
    </div>

    <section class="hero-section">
        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="hero-title">
                        ยินดีต้อนรับสู่<br>
                        <span style="color: var(--accent-color);">Han-Sang (ฮันซัง - 한상) Restaurant</span>
                    </h1>
                    <p class="hero-subtitle">
                        สัมผัสรสชาติแท้ของอาหารเกาหลีต้นตำรับ<br>
                        ด้วยวัตถุดิบคุณภาพและบรรยากาศสไตล์เกาหลีแท้ๆ
                    </p>
                    <div class="hero-buttons">
                        <a href="{{ route('menu.index') }}" class="btn btn-primary btn-lg me-3">
                            <i class="fas fa-utensils me-2"></i>ดูเมนูอาหาร
                        </a>
                        <a href="{{ route('qr.dine-in') }}" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-qrcode me-2"></i>สั่งอาหารที่ร้าน
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 d-none d-lg-block">
                    <div class="floating text-center">
                        <i class="fas fa-bowl-rice" style="font-size: 10rem; opacity: 0.2;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="display-4 fw-bold mb-3">หมวดหมู่อาหาร</h2>
                <p class="lead text-muted">เลือกประเภทอาหารที่คุณชื่นชอบ</p>
            </div>

            <div class="row g-4">
                @foreach ($categories as $index => $category)
                    <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="{{ $index * 100 }}">
                        <a href="{{ route('menu.index', ['category' => $category->id]) }}" class="text-decoration-none">
                            <div class="category-card">
                                <img src="{{ $category->image ? asset('storage/' . $category->image) : 'https://placehold.co/600x400?text=No+Image' }}"
                                    alt="{{ $category->name }}" class="card-img-top"
                                    style="width: 100%; height: 100%; object-fit: cover;"
                                    onerror="this.src='https://placehold.co/600x400?text=No+Image'">
                                <div class="category-card-content">
                                    <h3 class="category-card-title">{{ $category->name }}</h3>
                                    <p class="mb-0 small">{{ $category->name_en }}</p>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="display-4 fw-bold mb-3">เมนูยอดนิยม</h2>
                <p class="lead text-muted">เมนูที่ลูกค้าสั่งมากที่สุด</p>
            </div>

            <div class="row g-4">
                @foreach ($popularItems->take(8) as $index => $item)
                    <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <div class="card menu-item-card h-100">
                            @if ($item->is_spicy)
                                <span class="badge badge-spicy menu-item-badge">
                                    <i class="fas fa-fire me-1"></i>เผ็ด
                                </span>
                            @endif
                            @if ($item->is_popular)
                                <span class="badge badge-popular menu-item-badge"
                                    style="top: {{ $item->is_spicy ? '50px' : '15px' }}">
                                    <i class="fas fa-star me-1"></i>ยอดนิยม
                                </span>
                            @endif

                            <img src="{{ $item->image ? asset('storage/' . $item->image) : 'https://placehold.co/600x400?text=No+Image' }}"
                                alt="{{ $item->name }}" class="card-img-top"
                                style="width: 100%; height: 100%; object-fit: cover;"
                                onerror="this.src='https://placehold.co/600x400?text=No+Image'">

                            <div class="card-body">
                                <h5 class="card-title fw-bold">{{ $item->name }}</h5>
                                <p class="text-muted small mb-2">{{ $item->name_en }}</p>
                                <p class="card-text small text-muted">{{ Str::limit($item->description, 80) }}</p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <span class="price-tag">฿{{ number_format($item->price, 0) }}</span>
                                    <button class="btn btn-primary btn-sm add-to-cart" data-id="{{ $item->id }}"
                                        data-name="{{ $item->name }}" data-price="{{ $item->price }}">
                                        <i class="fas fa-plus me-1"></i>สั่ง
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-5" data-aos="fade-up">
                <a href="{{ route('menu.index') }}" class="btn btn-primary btn-lg">
                    ดูเมนูทั้งหมด <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>

    <section class="features-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6 col-lg-3 text-center" data-aos="fade-up" data-aos-delay="0">
                    <div class="feature-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h4 class="fw-bold mb-3">เปิดทุกวัน</h4>
                    <p class="text-muted">11:00 - 22:00 น.<br>พร้อมให้บริการทุกวัน</p>
                </div>

                <div class="col-md-6 col-lg-3 text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h4 class="fw-bold mb-3">บริการจัดส่ง</h4>
                    <p class="text-muted">จัดส่งฟรี สำหรับยอด<br>500 บาทขึ้นไป</p>
                </div>

                <div class="col-md-6 col-lg-3 text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-icon">
                        <i class="fas fa-qrcode"></i>
                    </div>
                    <h4 class="fw-bold mb-3">สแกน QR สั่งเลย</h4>
                    <p class="text-muted">สะดวก รวดเร็ว<br>ไม่ต้องรอเรียกพนักงาน</p>
                </div>

                <div class="col-md-6 col-lg-3 text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h4 class="fw-bold mb-3">รสชาติต้นตำรับ</h4>
                    <p class="text-muted">วัตถุดิบคุณภาพ<br>โดยเชฟมืออาชีพ</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5"
        style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 text-white" data-aos="fade-right">
                    <h2 class="display-5 fw-bold mb-3">음식 주문할 준비 되셨나요?</h2>
                    <p class="lead mb-0">온라인으로 간편하게 주문하시거나, 매장을 방문하여 진정한 한국 분위기를 경험해 보세요.</p>
                </div>
                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0" data-aos="fade-left">
                    {{-- <a href="{{ route('menu.index') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-shopping-cart me-2"></i>สั่งอาหารเลย
                    </a> --}}
                </div>
            </div>
        </div>
        <p>
        <p>
        <p>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 text-white" data-aos="fade-right">
                    <h2 class="display-5 fw-bold mb-3">พร้อมสั่งอาหารแล้วหรือยัง?</h2>
                    <p class="lead mb-0">สั่งออนไลน์ง่ายๆ หรือมาที่ร้านเพื่อสัมผัสบรรยากาศสไตล์เกาหลีแท้ๆ</p>
                </div>
                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0" data-aos="fade-left">
                    <a href="{{ route('menu.index') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-shopping-cart me-2"></i>Click Now !
                    </a>
                </div>
            </div>
        </div>
        <p>
        <p>
        <p>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 text-white" data-aos="fade-right">
                    <h2 class="display-5 fw-bold mb-3">Are you ready to order food?</h2>
                    <p class="lead mb-0">Order online easily, or visit our store to experience an authentic Korean
                        atmosphere.</p>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        // --- Admin Button Logic (แก้ไขใหม่ใช้ AJAX เพื่อ Force Redirect) ---
        function checkAdminAccess() {
            // 1. ถ้าเป็น Admin อยู่แล้ว ให้ไป Dashboard เลย
            @if (Auth::check() && Auth::user()->is_admin)
                window.location.href = "{{ route('admin.dashboard') }}";
                return;
            @endif

            // 2. ถ้ายังไม่ Login ให้แสดง Popup ใส่รหัส
            Swal.fire({
                title: 'Admin Access',
                html: `
                    <input type="email" id="admin-email" class="swal2-input" placeholder="Email" value="">
                    <input type="password" id="admin-password" class="swal2-input" placeholder="Password">
                `,
                confirmButtonText: 'เข้าสู่ระบบ',
                showCancelButton: true,
                focusConfirm: false,
                preConfirm: () => {
                    const email = Swal.getPopup().querySelector('#admin-email').value;
                    const password = Swal.getPopup().querySelector('#admin-password').value;
                    if (!email || !password) {
                        Swal.showValidationMessage(`กรุณากรอกข้อมูลให้ครบถ้วน`);
                    }
                    return {
                        email: email,
                        password: password
                    };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const email = result.value.email;
                    const password = result.value.password;

                    // 3. ตรวจสอบรหัส Hardcode ตามที่ขอ
                    if (email === 'testadmin@tmail.com' && password === 'tadmin1234') {

                        Swal.fire({
                            title: 'กำลังเข้าสู่ระบบ...',
                            didOpen: () => Swal.showLoading()
                        });

                        // 4. ส่ง Ajax ไป Login (เพื่อไม่ให้หน้าเว็บ Refresh ไป Home)
                        $.ajax({
                            url: '{{ route('login') }}',
                            method: 'POST',
                            data: {
                                email: email,
                                password: password,
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                // 5. Login สำเร็จ -> บังคับย้ายไปหน้า Admin Dashboard ทันที
                                window.location.href = "{{ route('admin.dashboard') }}";
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'เข้าสู่ระบบไม่สำเร็จ',
                                    text: 'อีเมลหรือรหัสผ่านถูกต้อง แต่ระบบไม่สามารถ Login ได้ (ตรวจสอบ Console)'
                                });
                            }
                        });

                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Access Denied',
                            text: 'อีเมลหรือรหัสผ่านไม่ถูกต้อง!'
                        });
                    }
                }
            });
        }

        // --- Existing Scripts (Add to Cart) ---
        $(document).ready(function() {
            $('.add-to-cart').click(function(e) {
                e.preventDefault();
                const itemId = $(this).data('id');
                const itemName = $(this).data('name');
                const itemPrice = $(this).data('price');

                $.ajax({
                    url: '{{ route('cart.add') }}',
                    method: 'POST',
                    data: {
                        menu_item_id: itemId,
                        quantity: 1,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#cartCount').text(response.cartCount);
                            Swal.fire({
                                icon: 'success',
                                title: 'เพิ่มลงตะกร้าแล้ว!',
                                text: itemName + ' ถูกเพิ่มลงตะกร้าเรียบร้อยแล้ว',
                                showConfirmButton: false,
                                timer: 1500,
                                toast: true,
                                position: 'top-end'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'เกิดข้อผิดพลาด',
                            text: 'ไม่สามารถเพิ่มสินค้าได้ กรุณาลองใหม่',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 2000
                        });
                    }
                });
            });
        });
    </script>
@endsection
