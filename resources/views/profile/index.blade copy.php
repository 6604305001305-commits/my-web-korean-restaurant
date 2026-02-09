@extends('layouts.app')

@section('title', 'ข้อมูลส่วนตัว - Korean Restaurant')

@section('styles')
<style>
    /* --- CSS ที่เหมือนกับหน้า Orders (เพื่อให้ธีมต่อเนื่องกัน) --- */
    .dashboard-header {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        padding: 3rem 0;
        color: white;
        margin-bottom: 2rem;
    }

    .sidebar-menu {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .sidebar-link {
        display: block;
        padding: 1rem 1.5rem;
        color: #495057;
        text-decoration: none;
        transition: all 0.3s;
        border-left: 4px solid transparent;
        font-weight: 500;
    }

    .sidebar-link:hover {
        background-color: #f8f9fa;
        color: var(--primary-color);
    }

    .sidebar-link.active {
        background-color: #fff5f5;
        color: var(--primary-color);
        border-left-color: var(--primary-color);
    }

    /* --- CSS เฉพาะหน้า Profile --- */
    .profile-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
        overflow: hidden;
    }

    .profile-cover {
        height: 150px;
        background: linear-gradient(135deg, #FF6B6B 0%, #FF8E53 100%);
        position: relative;
    }

    .profile-avatar-container {
        position: relative;
        margin-top: -75px;
        text-align: center;
    }

    .profile-avatar {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        border: 5px solid white;
        object-fit: cover;
        background: #fff;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .camera-btn {
        position: absolute;
        bottom: 10px;
        right: calc(50% - 60px);
        background: var(--primary-color);
        color: white;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
        border: 2px solid white;
    }

    .camera-btn:hover {
        transform: scale(1.1);
        background: #c62828;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(198, 40, 40, 0.25);
    }
</style>
@endsection

@section('content')
<div class="dashboard-header">
    <div class="container">
        <h2 class="fw-bold mb-0">บัญชีของฉัน</h2>
        <p class="mb-0 opacity-75">จัดการข้อมูลส่วนตัวและรหัสผ่าน</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row">
        <div class="col-lg-3 mb-4">
            <div class="sidebar-menu">
                <div class="p-4 text-center border-bottom">
                    <div class="mb-3">
                        @if (auth()->user()->profile_photo_url ?? false)
                        <img src="{{ auth()->user()->profile_photo_url }}" class="rounded-circle" width="80"
                            height="80">
                        @else
                        <div
                            style="width: 80px; height: 80px; background: #eee; border-radius: 50%; margin: 0 auto; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: #aaa;">
                            <i class="fas fa-user"></i>
                        </div>
                        @endif
                    </div>
                    <h5 class="fw-bold mb-0">{{ auth()->user()->name }}</h5>
                    <small class="text-muted">{{ auth()->user()->email }}</small>
                </div>
                <nav>
                    <a href="{{ route('profile.index') }}" class="sidebar-link active">
                        <i class="fas fa-user-circle me-2"></i>ข้อมูลส่วนตัว
                    </a>
                    <a href="{{ route('orders.index') }}" class="sidebar-link">
                        <i class="fas fa-receipt me-2"></i>คำสั่งซื้อของฉัน
                    </a>
                    <a href="{{ route('profile.address') }}" class="sidebar-link">
                        <i class="fas fa-map-marker-alt me-2"></i>ที่อยู่จัดส่ง
                    </a>
                    <hr class="my-1">
                    <a href="#" class="sidebar-link text-danger"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt me-2"></i>ออกจากระบบ
                    </a>
                </nav>
            </div>
        </div>

        <div class="col-lg-9">

            <div class="profile-card pb-4">
                <div class="profile-cover"></div>
                <div class="profile-avatar-container">
                    <div class="position-relative d-inline-block">
                        <img src="{{ auth()->user()->profile_photo_url ?? 'https://ui-avatars.com/api/?name=' . auth()->user()->name . '&background=random' }}"
                            alt="Profile" class="profile-avatar" id="avatarPreview">

                        <label for="avatarUpload" class="camera-btn">
                            <i class="fas fa-camera"></i>
                        </label>
                        <input type="file" id="avatarUpload" class="d-none" accept="image/*">
                    </div>
                    <h4 class="mt-3 fw-bold">{{ auth()->user()->name }}</h4>
                    <span class="badge bg-warning text-dark rounded-pill px-3">
                        <i class="fas fa-crown me-1"></i>Gold Member
                    </span>
                </div>
            </div>

            <div class="profile-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0"><i class="fas fa-user-edit me-2 text-primary"></i>แก้ไขข้อมูลส่วนตัว</h5>
                </div>

                <form action="#" method="POST"> @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">ชื่อ-นามสกุล</label>
                            <input type="text" class="form-control" name="name"
                                value="{{ auth()->user()->name }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">อีเมล <small class="text-muted">(เปลี่ยนไม่ได้)</small></label>
                            <input type="email" class="form-control bg-light" value="{{ auth()->user()->email }}"
                                readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">เบอร์โทรศัพท์</label>
                            <input type="tel" class="form-control" name="phone"
                                value="{{ auth()->user()->phone ?? '' }}" placeholder="0xx-xxx-xxxx">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">วันเกิด</label>
                            <input type="date" class="form-control" name="birthdate"
                                value="{{ auth()->user()->birthdate ?? '' }}">
                        </div>
                    </div>

                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            <i class="fas fa-save me-2"></i>บันทึกข้อมูล
                        </button>
                    </div>
                </form>
            </div>

            <div class="profile-card p-4">
                <h5 class="fw-bold mb-4"><i class="fas fa-lock me-2 text-primary"></i>เปลี่ยนรหัสผ่าน</h5>
                <form action="#" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">รหัสผ่านปัจจุบัน</label>
                            <input type="password" class="form-control" name="current_password">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">รหัสผ่านใหม่</label>
                            <input type="password" class="form-control" name="new_password">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">ยืนยันรหัสผ่านใหม่</label>
                            <input type="password" class="form-control" name="new_password_confirmation">
                        </div>
                    </div>
                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-outline-danger rounded-pill px-4">
                            เปลี่ยนรหัสผ่าน
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // สคริปต์สำหรับแสดงตัวอย่างรูปภาพเมื่อเลือกไฟล์ (Preview Image)
    document.getElementById('avatarUpload').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('avatarPreview').src = e.target.result;
            }
            reader.readAsDataURL(file);

            // แจ้งเตือนเล็กน้อยว่ารูปเปลี่ยนแล้ว (Optional)
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'เลือกรูปภาพแล้ว อย่าลืมกดบันทึก',
                showConfirmButton: false,
                timer: 3000
            });
        }
    });
</script>
@endsection