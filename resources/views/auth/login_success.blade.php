@extends('layouts.app')

@section('title', 'เข้าสู่ระบบสำเร็จ - Korean Restaurant')

@section('styles')
    <style>
        .login-success-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background-color: #fdfbf7;
            background-image: radial-gradient(#e0e0e0 1px, transparent 1px);
            background-size: 20px 20px;
            overflow: hidden;
        }

        .success-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            padding: 3rem 2rem;
            text-align: center;
            max-width: 450px;
            width: 100%;
            position: relative;
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .success-icon-wrapper {
            width: 100px;
            height: 100px;
            background: #e8f5e9;
            /* สีเขียวอ่อน */
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            position: relative;
            z-index: 2;
        }

        .check-icon {
            font-size: 3rem;
            color: #2ecc71;
            animation: checkScale 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) 0.3s backwards;
        }

        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-top: -40px;
            /* ดึงขึ้นไปทับ icon */
            position: relative;
            z-index: 3;
            animation: avatarPop 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) 0.5s backwards;
        }

        .btn-action {
            background: var(--primary-color);
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            color: white;
            text-decoration: none;
            display: block;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(198, 40, 40, 0.3);
        }

        .btn-action:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(198, 40, 40, 0.4);
            color: white;
        }

        .progress-bar-container {
            width: 100%;
            height: 4px;
            background: #f0f0f0;
            border-radius: 2px;
            margin-top: 2rem;
            overflow: hidden;
        }

        .progress-bar-fill {
            height: 100%;
            background: var(--primary-color);
            width: 0%;
            border-radius: 2px;
            animation: progressFill 3s linear forwards;
        }

        /* Animations */
        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes checkScale {
            from {
                transform: scale(0);
            }

            to {
                transform: scale(1);
            }
        }

        @keyframes avatarPop {
            from {
                transform: scale(0) translateY(20px);
                opacity: 0;
            }

            to {
                transform: scale(1) translateY(0);
                opacity: 1;
            }
        }

        @keyframes progressFill {
            from {
                width: 0%;
            }

            to {
                width: 100%;
            }
        }

        /* Confetti Effect (Optional CSS only implementation) */
        .confetti {
            position: absolute;
            width: 10px;
            height: 10px;
            background-color: #f00;
            animation: confettiFall 3s linear infinite;
            top: -10px;
        }

        @keyframes confettiFall {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 1;
            }

            100% {
                transform: translateY(100vh) rotate(360deg);
                opacity: 0;
            }
        }
    </style>
@endsection

@section('content')
    <div class="login-success-container">
        <div style="position: absolute; width: 100%; height: 100%; overflow: hidden; pointer-events: none;">
            <div class="confetti" style="left: 10%; background: #ffd700; animation-delay: 0s;"></div>
            <div class="confetti" style="left: 20%; background: #ff6b6b; animation-delay: 1s;"></div>
            <div class="confetti" style="left: 50%; background: #4facfe; animation-delay: 0.5s;"></div>
            <div class="confetti" style="left: 70%; background: #2ecc71; animation-delay: 2s;"></div>
            <div class="confetti" style="left: 85%; background: #ff9ff3; animation-delay: 1.5s;"></div>
        </div>

        <div class="success-card">
            <div class="success-icon-wrapper">
                <i class="fas fa-check check-icon"></i>
            </div>

            <img src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=c62828&color=fff' }}"
                alt="Profile" class="user-avatar">

            <h2 class="fw-bold mt-3 mb-1 text-dark">ยินดีต้อนรับกลับ!</h2>
            <h4 class="text-primary mb-3">{{ Auth::user()->name }}</h4>

            <p class="text-muted mb-4">
                เข้าสู่ระบบสำเร็จเรียบร้อย<br>
                กำลังพาคุณไปที่หน้าเมนูอาหาร...
            </p>

            <a href="{{ route('menu.index') }}" class="btn-action mb-3">
                <i class="fas fa-utensils me-2"></i>ไปที่หน้าเมนูทันที
            </a>

            <div class="d-flex justify-content-center gap-3">
                <a href="{{ url('/profile') }}" class="text-muted text-decoration-none small">
                    <i class="fas fa-user me-1"></i>ข้อมูลส่วนตัว
                </a>
                <span class="text-muted small">|</span>
                <a href="{{ url('/history') }}" class="text-muted text-decoration-none small">
                    <i class="fas fa-history me-1"></i>ประวัติการสั่ง
                </a>
            </div>

            <div class="progress-bar-container">
                <div class="progress-bar-fill"></div>
            </div>
            <small class="text-muted d-block mt-2" style="font-size: 0.75rem;">Redirecting automatically...</small>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Redirect อัตโนมัติเมื่อครบ 3 วินาที (ตามเวลา Animation ของ Progress Bar)
        setTimeout(function() {
            window.location.href = "{{ route('menu.index') }}";
        }, 7500);
    </script>
@endsection
