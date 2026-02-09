@extends('layouts.app')

@section('title', 'เข้าสู่ระบบ - Korean Restaurant')

@section('styles')
    <style>
        .auth-container {
            min-height: 100vh;
            /* เต็มจอ */
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            /* พื้นหลังสีนวลๆ สบายตา */
            background-color: #fdfbf7;
            background-image: radial-gradient(#e0e0e0 1px, transparent 1px);
            background-size: 20px 20px;
        }

        .auth-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            /* เงานุ่มและลึก */
            overflow: hidden;
            max-width: 1000px;
            width: 100%;
            display: flex;
            min-height: 600px;
            /* กำหนดความสูงขั้นต่ำเพื่อให้รูปดูสวย */
        }

        /* --- ส่วนรูปภาพด้านซ้าย --- */
        .auth-cover {
            position: relative;
            background-image: url('https://images.unsplash.com/photo-1580651315530-69c8e0026377?q=80&w=2070&auto=format&fit=crop');
            /* รูปอาหารเกาหลี */
            background-size: cover;
            background-position: center;
            width: 45%;
            /* ความกว้างรูป */
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 3rem;
            color: white;
        }

        /* Overlay สีแดงทับรูปเพื่อให้ตัวหนังสืออ่านง่าย */
        .auth-cover::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(198, 40, 40, 0.9) 0%, rgba(139, 0, 0, 0.85) 100%);
            z-index: 1;
        }

        .auth-cover-content {
            position: relative;
            z-index: 2;
        }

        /* --- ส่วนฟอร์มด้านขวา --- */
        .auth-form-side {
            width: 55%;
            padding: 3rem 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-label {
            font-weight: 600;
            color: #444;
            font-size: 0.95rem;
            margin-bottom: 0.5rem;
        }

        /* Input ดีไซน์ใหม่ */
        .input-group-custom {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .input-group-custom i.icon-start {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
            transition: 0.3s;
            z-index: 2;
        }

        .form-control {
            height: 50px;
            padding-left: 3rem;
            /* เว้นที่ให้ไอคอน */
            padding-right: 1rem;
            border: 2px solid #f0f0f0;
            border-radius: 12px;
            background-color: #f9f9f9;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background-color: #fff;
            border-color: var(--primary-color);
            box-shadow: 0 4px 15px rgba(198, 40, 40, 0.1);
        }

        /* เมื่อ Focus ให้ไอคอนเปลี่ยนสี */
        .form-control:focus+i.icon-start,
        .input-group-custom:focus-within i.icon-start {
            color: var(--primary-color);
        }

        .btn-login {
            background: var(--primary-color);
            border: none;
            height: 50px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1.1rem;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 12px rgba(198, 40, 40, 0.3);
            transition: all 0.3s ease;
            width: 100%;
            color: white;
        }

        .btn-login:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(198, 40, 40, 0.4);
            color: white;
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 2rem 0;
            color: #aaa;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #eee;
        }

        .divider span {
            padding: 0 1rem;
            font-size: 0.9rem;
        }

        .password-toggle {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #aaa;
            transition: 0.3s;
            z-index: 3;
        }

        .password-toggle:hover {
            color: var(--primary-color);
        }

        /* Responsive สำหรับมือถือ */
        @media (max-width: 991px) {
            .auth-card {
                flex-direction: column;
                max-width: 500px;
            }

            .auth-cover {
                width: 100%;
                padding: 2rem;
                min-height: 200px;
            }

            .auth-form-side {
                width: 100%;
                padding: 2rem;
            }
        }
    </style>
@endsection

@section('content')
    <div class="auth-container">
        <div class="auth-card" data-aos="zoom-in" data-aos-duration="800">

            <div class="auth-cover">
                <div class="auth-cover-content">
                    <div class="mb-4">
                        <div
                            style="background: white; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 5px 15px rgba(0,0,0,0.2);">
                            <i class="fas fa-utensils text-primary" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <h2 class="fw-bold mb-3">Korean Restaurant</h2>
                    <p class="mb-4 text-white-50">เข้าสู่ระบบเพื่อสัมผัสรสชาติเกาหลีแท้ๆ<br>พร้อมโปรโมชั่นพิเศษสำหรับสมาชิก
                    </p>

                    <div class="d-none d-lg-block mt-4 text-start bg-white bg-opacity-10 p-4 rounded-3 backdrop-blur">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-check-circle text-warning me-3"></i>
                            <span>วัตถุดิบนำเข้าจากเกาหลี</span>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-check-circle text-warning me-3"></i>
                            <span>สะสมแต้มแลกส่วนลด</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-warning me-3"></i>
                            <span>จัดส่งรวดเร็วทันใจ</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="auth-form-side">
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-dark">ยินดีต้อนรับกลับ! 👋</h3>
                    <p class="text-muted">กรุณากรอกข้อมูลเพื่อเข้าสู่ระบบ</p>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-1">
                        <label for="email" class="form-label">อีเมล</label>
                        <div class="input-group-custom">
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                                placeholder="name@example.com">
                            <i class="fas fa-envelope icon-start"></i>

                            @error('email')
                                <span class="invalid-feedback d-block mt-1" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-1">
                        <div class="d-flex justify-content-between align-items-center">
                            <label for="password" class="form-label">รหัสผ่าน</label>
                            @if (Route::has('password.request'))
                                <a class="text-primary small text-decoration-none fw-bold"
                                    href="{{ route('password.request') }}">
                                    ลืมรหัสผ่าน?
                                </a>
                            @endif
                        </div>
                        <div class="input-group-custom">
                            <input id="password" type="password"
                                class="form-control @error('password') is-invalid @enderror" name="password" required
                                autocomplete="current-password" placeholder="••••••••">
                            <i class="fas fa-lock icon-start"></i>
                            <i class="fas fa-eye password-toggle" onclick="togglePassword()"></i>

                            @error('password')
                                <span class="invalid-feedback d-block mt-1" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label text-muted small" for="remember">
                                จดจำการเข้าสู่ระบบของฉัน
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-login mb-3">
                        เข้าสู่ระบบ
                    </button>

                    <div class="divider">
                        <span>หรือ</span>
                    </div>

                    <div class="row g-2">
                        <div class="col-12 text-center mb-3">
                            <span class="text-muted">ยังไม่มีบัญชี? </span>
                            <a href="{{ route('register') }}" class="text-primary fw-bold text-decoration-none">
                                สมัครสมาชิก
                            </a>
                        </div>
                        <div class="col-12">
                            <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary w-100 rounded-pill py-2"
                                style="border: 2px solid #eee; font-weight: 500;">
                                <i class="fas fa-utensils me-2"></i>ดูเมนูอาหาร (Guest)
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.querySelector('.password-toggle');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
@endsection
