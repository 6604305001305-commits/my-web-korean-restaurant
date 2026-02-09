@extends('layouts.app')

@section('title', 'ลงทะเบียน - Korean Restaurant')

@section('styles')
    <style>
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background-color: #fdfbf7;
            background-image: radial-gradient(#e0e0e0 1px, transparent 1px);
            background-size: 20px 20px;
        }

        .auth-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            max-width: 1000px;
            width: 100%;
            display: flex;
            min-height: 600px;
        }

        /* --- ส่วนรูปภาพด้านซ้าย --- */
        .auth-cover {
            position: relative;
            /* เปลี่ยนเป็นรูปปิ้งย่างเกาหลีเพื่อให้ต่างจากหน้า Login เล็กน้อย */
            background-image: url('https://images.unsplash.com/photo-1553163147-62195751a9f7?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            width: 45%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 3rem;
            color: white;
        }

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

        .input-group-custom {
            position: relative;
            margin-bottom: 1rem;
        }

        .input-group-custom i.icon-start {
            position: absolute;
            left: 20px;
            top: 25px;
            /* ปรับตำแหน่งกึ่งกลางตามความสูง input */
            transform: translateY(-50%);
            color: #aaa;
            transition: 0.3s;
            z-index: 2;
        }

        /* กรณี input ปกติ (ไม่ใช่ textarea) */
        .input-group-custom input.form-control+i.icon-start {
            top: 50%;
        }

        .form-control {
            height: 50px;
            padding-left: 3rem;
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

        .form-control:focus+i.icon-start,
        .input-group-custom:focus-within i.icon-start {
            color: var(--primary-color);
        }

        .btn-register {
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

        .btn-register:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(198, 40, 40, 0.4);
            color: white;
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 1.5rem 0;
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

        /* Strength Meter Styles */
        .strength-meter {
            height: 4px;
            background: #eee;
            border-radius: 4px;
            overflow: hidden;
            margin-top: 8px;
            display: flex;
        }

        .strength-meter-fill {
            height: 100%;
            width: 0;
            transition: all 0.3s ease;
            border-radius: 4px;
        }

        .strength-weak {
            background: #ff4d4d;
            width: 33%;
        }

        .strength-medium {
            background: #ffc107;
            width: 66%;
        }

        .strength-strong {
            background: #2ecc71;
            width: 100%;
        }

        #strengthText {
            font-size: 0.8rem;
            margin-top: 5px;
            display: block;
            text-align: right;
            font-weight: 500;
        }

        /* Responsive */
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
                            <i class="fas fa-user-plus text-primary" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <h2 class="fw-bold mb-3">สมัครสมาชิก</h2>
                    <p class="mb-4 text-white-50">ร่วมเป็นส่วนหนึ่งของครอบครัว Korean Restaurant<br>เพื่อรับสิทธิพิเศษมากมาย
                    </p>

                    <div class="d-none d-lg-block mt-4 text-start bg-white bg-opacity-10 p-4 rounded-3 backdrop-blur">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-gift text-warning me-3"></i>
                            <span>รับส่วนลดทันที 10% เมื่อสมัคร</span>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-history text-warning me-3"></i>
                            <span>บันทึกประวัติการสั่งอาหาร</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-truck text-warning me-3"></i>
                            <span>ติดตามสถานะจัดส่งได้ง่ายๆ</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="auth-form-side">
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-dark">สร้างบัญชีใหม่ ✨</h3>
                    <p class="text-muted">กรอกข้อมูลด้านล่างเพื่อเริ่มต้นใช้งาน</p>
                </div>

                <form method="POST" action="{{ route('register') }}" id="registerForm">
                    @csrf

                    <div class="mb-1">
                        <label for="name" class="form-label">ชื่อ-นามสกุล</label>
                        <div class="input-group-custom">
                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                                name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                                placeholder="เช่น สมชาย ใจดี">
                            <i class="fas fa-user icon-start"></i>

                            @error('name')
                                <span class="invalid-feedback d-block mt-1">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-1">
                        <label for="email" class="form-label">อีเมล</label>
                        <div class="input-group-custom">
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                name="email" value="{{ old('email') }}" required autocomplete="email"
                                placeholder="name@example.com">
                            <i class="fas fa-envelope icon-start"></i>

                            @error('email')
                                <span class="invalid-feedback d-block mt-1">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-1">
                        <label for="password" class="form-label">รหัสผ่าน</label>
                        <div class="input-group-custom">
                            <input id="password" type="password"
                                class="form-control @error('password') is-invalid @enderror" name="password" required
                                autocomplete="new-password" placeholder="อย่างน้อย 8 ตัวอักษร">
                            <i class="fas fa-lock icon-start"></i>
                            <i class="fas fa-eye password-toggle" onclick="togglePassword('password')"></i>

                            @error('password')
                                <span class="invalid-feedback d-block mt-1">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="strength-meter">
                            <div class="strength-meter-fill" id="strengthMeter"></div>
                        </div>
                        <small id="strengthText"></small>
                    </div>

                    <div class="mb-3">
                        <label for="password-confirm" class="form-label">ยืนยันรหัสผ่าน</label>
                        <div class="input-group-custom">
                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation"
                                required autocomplete="new-password" placeholder="กรอกรหัสผ่านอีกครั้ง">
                            <i class="fas fa-lock icon-start"></i>
                            <i class="fas fa-eye password-toggle" onclick="togglePassword('password-confirm')"></i>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="terms" required>
                            <label class="form-check-label text-muted small" for="terms">
                                ฉันยอมรับ <a href="#" class="text-primary text-decoration-none">เงื่อนไขการใช้งาน</a>
                                และ <a href="#" class="text-primary text-decoration-none">นโยบายความเป็นส่วนตัว</a>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-register mb-3">
                        สร้างบัญชี
                    </button>

                    <div class="divider">
                        <span>หรือ</span>
                    </div>

                    <div class="text-center">
                        <span class="text-muted">มีบัญชีอยู่แล้ว? </span>
                        <a href="{{ route('login') }}" class="text-primary fw-bold text-decoration-none">
                            เข้าสู่ระบบ
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Toggle password visibility
        function togglePassword(id) {
            const input = document.getElementById(id);
            const icon = input.nextElementSibling.nextElementSibling || input
            .nextElementSibling; // Handle confirm pass structure

            // Fix selector logic for the icon
            const toggleIcon = input.parentNode.querySelector('.password-toggle');

            if (input.type === 'password') {
                input.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Password strength meter
        document.getElementById('password').addEventListener('input', function(e) {
            const password = e.target.value;
            const meter = document.getElementById('strengthMeter');
            const text = document.getElementById('strengthText');

            let strength = 0;
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;

            meter.className = 'strength-meter-fill';
            text.textContent = '';

            if (password.length > 0) {
                if (strength <= 1) {
                    meter.classList.add('strength-weak');
                    text.textContent = 'อ่อนแอ';
                    text.style.color = '#ff4d4d';
                } else if (strength <= 2) {
                    meter.classList.add('strength-medium');
                    text.textContent = 'ปานกลาง';
                    text.style.color = '#ffc107';
                } else {
                    meter.classList.add('strength-strong');
                    text.textContent = 'แข็งแรง';
                    text.style.color = '#2ecc71';
                }
            } else {
                meter.style.width = '0';
            }
        });

        // Form validation
        $('#registerForm').submit(function(e) {
            const password = $('#password').val();
            const confirmPassword = $('#password-confirm').val();
            const terms = $('#terms').is(':checked');

            if (password !== confirmPassword) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'รหัสผ่านไม่ตรงกัน',
                    text: 'กรุณากรอกรหัสผ่านให้ตรงกันทั้งสองช่อง',
                    confirmButtonColor: '#c62828'
                });
                return false;
            }

            if (password.length < 8) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'รหัสผ่านสั้นเกินไป',
                    text: 'กรุณากรอกรหัสผ่านอย่างน้อย 8 ตัวอักษร',
                    confirmButtonColor: '#c62828'
                });
                return false;
            }

            if (!terms) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'ข้อกำหนดการใช้งาน',
                    text: 'กรุณายอมรับเงื่อนไขการใช้งานก่อนสมัครสมาชิก',
                    confirmButtonColor: '#c62828'
                });
                return false;
            }
        });
    </script>
@endsection
