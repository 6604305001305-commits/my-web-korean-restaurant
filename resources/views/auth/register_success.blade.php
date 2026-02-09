@extends('layouts.app')

@section('title', 'สมัครสมาชิกสำเร็จ - Korean Restaurant')

@section('styles')
    <style>
        .register-success-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background-color: #fdfbf7;
            background-image: radial-gradient(#e0e0e0 1px, transparent 1px);
            background-size: 20px 20px;
            overflow: hidden;
            position: relative;
        }

        .success-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            padding: 3rem 2rem;
            text-align: center;
            max-width: 500px;
            width: 100%;
            position: relative;
            z-index: 10;
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .icon-container {
            width: 120px;
            height: 120px;
            background: #e8f5e9;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            position: relative;
        }

        .icon-container::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 2px solid #2ecc71;
            animation: ripple 2s infinite;
        }

        .success-icon {
            font-size: 3.5rem;
            color: #2ecc71;
            animation: scaleCheck 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) 0.3s backwards;
        }

        .welcome-badge {
            background: linear-gradient(135deg, #ffd700 0%, #ffb900 100%);
            color: #fff;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 1rem;
            box-shadow: 0 4px 10px rgba(255, 185, 0, 0.3);
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .btn-primary-custom {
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

        .btn-primary-custom:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(198, 40, 40, 0.4);
            color: white;
        }

        .btn-outline-custom {
            background: transparent;
            border: 2px solid #eee;
            padding: 0.8rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            color: #666;
            text-decoration: none;
            display: block;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn-outline-custom:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
            background: #fff5f5;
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

        @keyframes scaleCheck {
            from {
                transform: scale(0);
            }

            to {
                transform: scale(1);
            }
        }

        @keyframes ripple {
            0% {
                transform: scale(1);
                opacity: 0.6;
            }

            100% {
                transform: scale(1.5);
                opacity: 0;
            }
        }

        /* Confetti */
        .confetti {
            position: absolute;
            width: 10px;
            height: 10px;
            background-color: #f00;
            animation: confettiFall 4s linear infinite;
        }

        @keyframes confettiFall {
            0% {
                transform: translateY(-10vh) rotate(0deg);
                opacity: 1;
            }

            100% {
                transform: translateY(110vh) rotate(720deg);
                opacity: 0;
            }
        }
    </style>
@endsection

@section('content')
    <div class="register-success-container">
        <div style="position: absolute; width: 100%; height: 100%; pointer-events: none;">
            @for ($i = 0; $i < 20; $i++)
                <div class="confetti"
                    style="
                    left: {{ rand(0, 100) }}%;
                    animation-delay: {{ rand(0, 20) / 10 }}s;
                    background-color: {{ ['#ff6b6b', '#ffd93d', '#6c5ce7', '#00cec9'][rand(0, 3)] }};
                ">
                </div>
            @endfor
        </div>

        <div class="success-card">
            <div class="icon-container">
                <i class="fas fa-user-check success-icon"></i>
            </div>

            <div class="welcome-badge">
                <i class="fas fa-star me-1"></i> สมาชิกใหม่
            </div>

            <h2 class="fw-bold mb-2">สมัครสมาชิกสำเร็จ!</h2>
            <p class="text-muted mb-4">
                ยินดีต้อนรับคุณ <strong>{{ auth()->user()->name }}</strong><br>
                ขอบคุณที่มาร่วมเป็นครอบครัวเดียวกันกับเรา
            </p>

            <div class="row g-3">
                <div class="col-12">
                    <a href="{{ route('menu.index') }}" class="btn-primary-custom">
                        <i class="fas fa-utensils me-2"></i>เลือกดูเมนูอาหาร
                    </a>
                </div>
                <div class="col-6">
                    <a href="{{ route('home') }}" class="btn-outline-custom">
                        <i class="fas fa-home me-1"></i>หน้าแรก
                    </a>
                </div>
                <div class="col-6">
                    <a href="{{ url('/profile') }}" class="btn-outline-custom">
                        <i class="fas fa-user-cog me-1"></i>ข้อมูลส่วนตัว
                    </a>
                </div>
            </div>

            <div class="mt-4 pt-3 border-top">
                <small class="text-muted">
                    <i class="fas fa-spinner fa-spin me-1"></i> กำลังพาคุณไปที่หน้าเมนูอาหาร...
                </small>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Auto Redirect
        setTimeout(function() {
            window.location.href = "{{ route('menu.index') }}";
        }, 7500); // 7.5 วินาที
    </script>
@endsection
