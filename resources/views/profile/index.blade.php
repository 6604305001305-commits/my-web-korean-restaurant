@extends('layouts.app')

@section('title', 'โปรไฟล์ - Han-Sang Korean Restaurant')

@section('styles')
    <style>
        :root {
            --header-height: 250px;
        }

        /* Profile Header Area */
        .profile-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #2c3e50 100%);
            padding-top: 4rem;
            padding-bottom: 5rem;
            color: white;
            position: relative;
            overflow: hidden;
            margin-bottom: 3rem;
        }

        /* Background Pattern Decoration */
        .profile-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        /* Profile Avatar Container */
        .avatar-container {
            position: relative;
            width: 150px;
            height: 150px;
            margin: 0 auto 1rem;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .avatar-container:hover {
            transform: scale(1.05);
        }

        .profile-avatar {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: white;
            padding: 4px;
            /* Border thickness */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            position: relative;
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .avatar-placeholder {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: white;
        }

        /* Camera Icon Overlay */
        .avatar-overlay {
            position: absolute;
            bottom: 5px;
            right: 5px;
            background: var(--primary-color);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid white;
            transition: all 0.2s ease;
        }

        .avatar-container:hover .avatar-overlay {
            transform: scale(1.1);
            background: #d32f2f;
        }

        /* Cards */
        .profile-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
            border: 1px solid rgba(0, 0, 0, 0.02);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .profile-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        /* Form Styling */
        .form-label {
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .form-control {
            border: 2px solid #edf2f7;
            border-radius: 12px;
            padding: 0.8rem 1rem;
            transition: all 0.3s ease;
            background-color: #f8fafc;
        }

        .form-control:focus {
            background-color: white;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(var(--primary-rgb), 0.1);
        }

        /* Stats Box */
        .stats-box {
            background: linear-gradient(145deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 16px;
            padding: 1.5rem;
            text-align: center;
            margin-bottom: 1rem;
            border: 1px solid #edf2f7;
            transition: all 0.3s ease;
        }

        .stats-box:hover {
            border-color: var(--primary-color);
            background: #fff5f5;
        }

        .stats-number {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary-color);
            line-height: 1.2;
        }

        .stats-label {
            color: #718096;
            font-size: 0.9rem;
            font-weight: 500;
        }
    </style>
@endsection

@section('content')
    <div class="profile-header">
        <div class="container text-center">
            <div class="avatar-container" onclick="document.getElementById('avatarInput').click();" data-aos="zoom-in">
                <div class="profile-avatar">
                    @if (Auth::user()->avatar)
                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" id="avatarPreview" alt="Profile">
                    @else
                        <div class="avatar-placeholder" id="avatarPlaceholder">
                            <span id="avatarInitial">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                            <img src="" id="avatarPreview" alt="Preview" style="display: none;">
                        </div>
                    @endif
                </div>
                <div class="avatar-overlay">
                    <i class="fas fa-camera"></i>
                </div>
            </div>

            <h1 class="display-5 fw-bold mb-2" data-aos="fade-up">{{ $user->name }}</h1>
            <p class="lead mb-0 opacity-75" data-aos="fade-up" data-aos-delay="100">
                <i class="fas fa-envelope me-2"></i>{{ $user->email }}
                @if ($user->phone)
                    <span class="mx-2">|</span> <i class="fas fa-phone me-2"></i>{{ $user->phone }}
                @endif
            </p>
        </div>
    </div>

    <div class="container" style="margin-top: -3rem;">
        <div class="row">
            <div class="col-lg-8">

                <div class="profile-card" data-aos="fade-up">
                    <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-user-edit text-primary fa-lg"></i>
                        </div>
                        <h4 class="fw-bold m-0">แก้ไขข้อมูลส่วนตัว</h4>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH') <input type="file" name="avatar" id="avatarInput" class="d-none"
                            accept="image/*" onchange="previewImage(this)">

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label">ชื่อ-นามสกุล <span class="text-danger">*</span></label>
                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">อีเมล <span class="text-danger">*</span></label>
                                <input type="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">เบอร์โทรศัพท์</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i
                                            class="fas fa-phone text-muted"></i></span>
                                    <input type="tel" name="phone"
                                        class="form-control border-start-0 ps-0 @error('phone') is-invalid @enderror"
                                        value="{{ old('phone', $user->phone) }}" placeholder="08X-XXX-XXXX">
                                </div>
                                @error('phone')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">วันเกิด</label>
                                <input type="date" name="birthday"
                                    class="form-control @error('birthday') is-invalid @enderror"
                                    value="{{ old('birthday', $user->birthday) }}">
                                @error('birthday')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">ที่อยู่จัดส่ง</label>
                                <textarea name="address" rows="3" class="form-control @error('address') is-invalid @enderror"
                                    placeholder="บ้านเลขที่, ถนน, แขวง/ตำบล...">{{ old('address', $user->address) }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm">
                                    <i class="fas fa-save me-2"></i>บันทึกการเปลี่ยนแปลง
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="profile-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
                        <div class="bg-warning bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-key text-warning fa-lg"></i>
                        </div>
                        <h4 class="fw-bold m-0">เปลี่ยนรหัสผ่าน</h4>
                    </div>

                    <form action="{{ route('profile.update-password') }}" method="POST" id="passwordForm">
                        @csrf
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">รหัสผ่านปัจจุบัน <span class="text-danger">*</span></label>
                                <div class="position-relative">
                                    <input type="password" name="current_password" id="currentPassword"
                                        class="form-control" required>
                                    <i class="fas fa-eye position-absolute top-50 end-0 translate-middle-y me-3 text-muted cursor-pointer"
                                        onclick="togglePassword('currentPassword', this)" style="cursor: pointer;"></i>
                                </div>
                                @error('current_password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">รหัสผ่านใหม่ <span class="text-danger">*</span></label>
                                <div class="position-relative">
                                    <input type="password" name="password" id="newPassword" class="form-control"
                                        minlength="8" required>
                                    <i class="fas fa-eye position-absolute top-50 end-0 translate-middle-y me-3 text-muted cursor-pointer"
                                        onclick="togglePassword('newPassword', this)" style="cursor: pointer;"></i>
                                </div>
                                @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">ยืนยันรหัสผ่านใหม่ <span class="text-danger">*</span></label>
                                <div class="position-relative">
                                    <input type="password" name="password_confirmation" id="confirmPassword"
                                        class="form-control" minlength="8" required>
                                    <i class="fas fa-eye position-absolute top-50 end-0 translate-middle-y me-3 text-muted cursor-pointer"
                                        onclick="togglePassword('confirmPassword', this)" style="cursor: pointer;"></i>
                                </div>
                            </div>

                            <div class="col-12 mt-3">
                                <button type="submit"
                                    class="btn btn-warning text-white btn-lg w-100 rounded-pill shadow-sm">
                                    <i class="fas fa-lock me-2"></i>อัพเดทรหัสผ่าน
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="profile-card p-4" data-aos="fade-left" style="position: sticky; top: 20px; z-index: 10;">
                    <h5 class="fw-bold mb-4 text-center">
                        ภาพรวมบัญชี
                    </h5>

                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <div class="stats-box h-100">
                                <div class="stats-number">
                                    {{ \App\Models\Order::where('user_id', $user->id)->count() }}
                                </div>
                                <div class="stats-label">คำสั่งซื้อ</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stats-box h-100">
                                <div class="stats-number text-success">
                                    {{ \App\Models\Order::where('user_id', $user->id)->where('status', 'completed')->count() }}
                                </div>
                                <div class="stats-label">สำเร็จ</div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="stats-box">
                                <div class="stats-number text-primary">
                                    ฿{{ number_format(\App\Models\Order::where('user_id', $user->id)->sum('total'), 0) }}
                                </div>
                                <div class="stats-label">ยอดใช้จ่ายรวม</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="{{ route('orders.my-orders') }}" class="btn btn-outline-primary py-2">
                            <div class="d-flex align-items-center justify-content-center">
                                <i class="fas fa-receipt me-2"></i>ประวัติคำสั่งซื้อ
                            </div>
                        </a>
                        <a href="{{ route('menu.index') }}" class="btn btn-primary py-2 text-white">
                            <div class="d-flex align-items-center justify-content-center">
                                <i class="fas fa-utensils me-2"></i>สั่งอาหารเลย
                            </div>
                        </a>

                        <hr class="my-2">

                        <a href="{{ route('logout') }}" class="btn btn-light text-danger py-2"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <div class="d-flex align-items-center justify-content-center">
                                <i class="fas fa-sign-out-alt me-2"></i>ออกจากระบบ
                            </div>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // ฟังก์ชัน Toggle ดูรหัสผ่าน
        function togglePassword(inputId, icon) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // ฟังก์ชัน Preview รูปภาพก่อนอัปโหลด
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    // กรณีที่มีรูปเดิมอยู่แล้ว
                    var imgPreview = document.getElementById('avatarPreview');

                    // กรณีที่เป็น Placeholder (ยังไม่มีรูป)
                    var placeholder = document.getElementById('avatarPlaceholder');
                    var initial = document.getElementById('avatarInitial');

                    if (placeholder) {
                        initial.style.display = 'none'; // ซ่อนตัวอักษรย่อ
                        imgPreview.style.display = 'block'; // แสดง tag img
                        placeholder.classList.remove('avatar-placeholder'); // เอากรอบสีออก (ถ้าต้องการ)
                        placeholder.style.background = 'none';
                    }

                    imgPreview.src = e.target.result;
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        // Validate รหัสผ่าน
        $('#passwordForm').submit(function(e) {
            const password = $('#newPassword').val();
            const confirm = $('#confirmPassword').val();

            if (password !== confirm) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'รหัสผ่านไม่ตรงกัน',
                    text: 'กรุณากรอกรหัสผ่านใหม่และการยืนยันให้ตรงกัน',
                    confirmButtonColor: 'var(--primary-color)'
                });
            }
        });

        // Feedback เมื่อบันทึกสำเร็จ (ถ้า Controller ส่ง session('success') มา)
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'สำเร็จ!',
                text: "{{ session('success') }}",
                timer: 2000,
                showConfirmButton: false
            });
        @endif
    </script>
@endsection
