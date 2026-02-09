@extends('layouts.app')

@section('title', 'ที่อยู่จัดส่ง - Korean Restaurant')

@section('styles')
    <style>
        /* ใช้สไตล์เดียวกับหน้า Profile และ Orders */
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

        /* สไตล์สำหรับ Card เนื้อหาหลัก */
        .content-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 2rem;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(198, 40, 40, 0.25);
        }

        .btn-save {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border: none;
            box-shadow: 0 4px 15px rgba(198, 40, 40, 0.3);
            transition: all 0.3s;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(198, 40, 40, 0.4);
        }
    </style>
@endsection

@section('content')
    <div class="dashboard-header">
        <div class="container">
            <h2 class="fw-bold mb-0">บัญชีของฉัน</h2>
            <p class="mb-0 opacity-75">จัดการข้อมูลส่วนตัวและที่อยู่จัดส่ง</p>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row">
            <div class="col-lg-3 mb-4">
                <div class="sidebar-menu">
                    <div class="p-4 text-center border-bottom">
                        <div class="mb-3">
                            <div
                                style="width: 80px; height: 80px; background: #eee; border-radius: 50%; margin: 0 auto; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: #aaa; overflow: hidden;">
                                @if (Auth::user()->profile_photo_path)
                                    <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}"
                                        style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <i class="fas fa-user"></i>
                                @endif
                            </div>
                        </div>
                        <h5 class="fw-bold mb-0">{{ Auth::user()->name }}</h5>
                        <small class="text-muted">{{ Auth::user()->email }}</small>
                    </div>
                    <nav>
                        <a href="{{ route('profile.index') }}"
                            class="sidebar-link {{ Route::is('profile.index') ? 'active' : '' }}">
                            <i class="fas fa-user-circle me-2"></i>ข้อมูลส่วนตัว
                        </a>
                        <a href="{{ route('orders.index') }}"
                            class="sidebar-link {{ Route::is('orders.*') ? 'active' : '' }}">
                            <i class="fas fa-receipt me-2"></i>คำสั่งซื้อของฉัน
                        </a>
                        <a href="{{ route('profile.address') }}"
                            class="sidebar-link {{ Route::is('profile.address') ? 'active' : '' }}">
                            <i class="fas fa-map-marker-alt me-2"></i>ที่อยู่จัดส่ง
                        </a>
                        <hr class="my-1">
                        <a href="#" class="sidebar-link text-danger"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt me-2"></i>ออกจากระบบ
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </nav>
                </div>
            </div>

            <div class="col-lg-9">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="content-card">
                    <h5 class="fw-bold mb-4 pb-3 border-bottom">
                        <i class="fas fa-map-marked-alt me-2 text-primary"
                            style="font-size: 1.2rem;"></i>จัดการที่อยู่จัดส่ง
                    </h5>

                    <form action="{{ route('profile.updateAddress') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="address" class="form-label fw-bold">ที่อยู่ปัจจุบัน</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white text-muted border-end-0"><i
                                        class="fas fa-home"></i></span>
                                <textarea class="form-control border-start-0 ps-0" id="address" name="address" rows="5"
                                    placeholder="กรอกที่อยู่จัดส่งของคุณที่นี่... (เช่น บ้านเลขที่, หมู่, ถนน, แขวง/ตำบล, เขต/อำเภอ, จังหวัด, รหัสไปรษณีย์)"
                                    style="resize: none;">{{ old('address', $user->address) }}</textarea>
                            </div>
                            <div class="form-text text-muted mt-2">
                                <i class="fas fa-info-circle me-1"></i>ที่อยู่นี้จะถูกใช้เป็นค่าเริ่มต้นในหน้าชำระเงิน
                                เพื่อความสะดวกรวดเร็ว
                            </div>
                            @error('address')
                                <span class="text-danger small mt-1 d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary btn-save rounded-pill px-4 py-2 fw-bold">
                                <i class="fas fa-save me-2"></i>บันทึกที่อยู่
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
