@extends('layouts.app')

@section('title', 'ยืนยันคำสั่งซื้อ - Korean Restaurant')

@section('styles')
    <style>
        .confirmation-container {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 0;
            background-color: #f8f9fa;
        }

        .confirmation-card {
            background: white;
            border-radius: 25px;
            padding: 3rem;
            box-shadow: 0 10px 50px rgba(0, 0, 0, 0.1);
            max-width: 800px;
            width: 100%;
            margin: 0 auto;
            position: relative;
            overflow: hidden;
        }

        /* Success Icon Animation */
        .success-icon-wrapper {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            box-shadow: 0 10px 30px rgba(46, 204, 113, 0.3);
            animation: bounceIn 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .success-icon {
            font-size: 4rem;
            color: white;
        }

        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3);
            }

            50% {
                opacity: 1;
                transform: scale(1.05);
            }

            70% {
                transform: scale(0.9);
            }

            100% {
                transform: scale(1);
            }
        }

        .order-number-badge {
            background: #f1f3f5;
            color: #343a40;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            display: inline-block;
            font-size: 1.2rem;
            font-weight: 700;
            margin: 1rem 0 2rem;
            border: 2px solid #dee2e6;
        }

        .info-group {
            background: #ffffff;
            border: 1px solid #e9ecef;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 0.8rem 0;
            border-bottom: 1px solid #f1f3f5;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #868e96;
            font-weight: 500;
        }

        .info-value {
            font-weight: 600;
            color: #212529;
            text-align: right;
        }

        .status-badge {
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status-pending {
            background: #fff9db;
            color: #f08c00;
        }

        .status-confirmed {
            background: #e6fcf5;
            color: #0ca678;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            justify-content: center;
        }

        .action-buttons .btn {
            padding: 0.8rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            min-width: 160px;
        }

        /* Confetti Canvas */
        #confetti-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 9999;
        }
    </style>
@endsection

@section('content')
    <div class="confirmation-container">
        <div class="container">
            <div class="confirmation-card" data-aos="zoom-in">

                <div class="success-icon-wrapper">
                    <i class="fas fa-check success-icon"></i>
                </div>

                <div class="text-center mb-4">
                    <h1 class="fw-bold mb-2">สั่งอาหารสำเร็จ!</h1>
                    <p class="text-muted mb-0">ขอบคุณที่ไว้วางใจใช้บริการ Han-Sang Restaurant</p>

                    <div class="order-number-badge">
                        <i class="fas fa-hashtag me-2 text-muted"></i>{{ $order->order_number }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="info-group">
                            <h5 class="fw-bold mb-3 text-primary"><i class="fas fa-user me-2"></i>ข้อมูลลูกค้า</h5>
                            <div class="info-row">
                                <span class="info-label">ชื่อผู้สั่ง</span>
                                <span class="info-value">{{ $order->customer_name }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">เบอร์โทรศัพท์</span>
                                <span class="info-value">{{ $order->customer_phone }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">ประเภท</span>
                                <span class="info-value">
                                    @if ($order->order_type == 'online')
                                        <i class="fas fa-truck me-1"></i>สั่งกลับบ้าน
                                    @else
                                        <i class="fas fa-utensils me-1"></i>ทานที่ร้าน (โต๊ะ
                                        {{ $order->table->table_number ?? '-' }})
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-group">
                            <h5 class="fw-bold mb-3 text-primary"><i class="fas fa-wallet me-2"></i>การชำระเงิน</h5>
                            <div class="info-row">
                                <span class="info-label">ยอดรวมสุทธิ</span>
                                <span class="info-value text-danger fw-bold">฿{{ number_format($order->total, 2) }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">วิธีการชำระ</span>
                                <span class="info-value">
                                    @if ($order->payment && $order->payment->payment_method == 'cash')
                                        เงินสด
                                    @elseif ($order->payment && $order->payment->payment_method == 'bank_transfer')
                                        โอนเงิน
                                    @elseif ($order->payment && $order->payment->payment_method == 'promptpay')
                                        PromptPay
                                    @else
                                        {{ $order->payment->payment_method ?? '-' }}
                                    @endif
                                </span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">สถานะ</span>
                                <span class="info-value">
                                    @if ($order->status == 'pending')
                                        <span class="status-badge status-pending">รอดำเนินการ</span>
                                    @elseif($order->status == 'confirmed')
                                        <span class="status-badge status-confirmed">ยืนยันแล้ว</span>
                                    @else
                                        {{ $order->status }}
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="alert alert-success text-center border-0 bg-success bg-opacity-10">
                    <i class="fas fa-clock me-2"></i>
                    @if ($order->order_type == 'dine_in')
                        อาหารของคุณกำลังถูกจัดเตรียม และจะนำมาเสิร์ฟที่โต๊ะในไม่ช้า
                    @else
                        อาหารของคุณจะพร้อมจัดส่งภายใน 30-45 นาที
                    @endif
                </div>

                <div class="action-buttons flex-column flex-sm-row">
                    <a href="{{ route('menu.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-utensils me-2"></i>สั่งเพิ่ม
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-primary">
                        <i class="fas fa-home me-2"></i>กลับหน้าแรก
                    </a>
                </div>

            </div>
        </div>
    </div>

    <canvas id="confetti-canvas"></canvas>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>

    <script>
        $(document).ready(function() {
            // 1. Play Success Sound (เสียงติ๊ง)
            var audio = new Audio(
                'data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBSuBzvLZiTYIG2m98OScTgwOUKXh8LljHAU0j9XXy3srBSl+zPLaizsIHGS57OihUBELTKXh8bllHQU2kNbXy3orBSh/y/PajDoIHmW86+mjTxEKTKPg8bllHAU1kdXVzXkqBSd+yvPbi0EJHmS56+mjUBEKTKLf8LllHAU1kdXUzHkqBSh+yfPaijsIG2S56+mjUBEKTKPg8bllHAU2kdXVzXkqBSd+yvPbizsIHmS56+mjUBEKTKPg8bllHAU2kdXVzXkqBSd+yvPbizsIHmS56+mjUBEKTKPg8bllHAU2kdXVzXkqBSd+yvPbizsIHmS56+mjUBEKTKPg8bllHAU2kdXVzXkqBSd+yvPbizsIHmS56+mjUBEKTKPg8bllHAU2kdXVzXkqBSd+yvPbizsIHmS56+mjUBEKTKPg8bllHAU2kdXVzXkqBSd+yvPbizsIHmS56+mjUBEKTKPg8bllHAU2kdXVzXkqBSd+yvPbizsIHmS56+mjUBEKTKPg8bllHAU2kdXVzXkqBSd+yvPbizsIHmS56+mjUBEKTKPg8bllHAU2kdXVzXkqBSd+yvPbizsIHmS56+mjUBEKTKPg8bllHAU2kdXVzXkqBSd+yvPbizsIHmS56+mjUBEKTKPg8bllHAU2kdXVzXkqBSd+yvPbizsIHmS56+mjUBEKTKPg8bllHAU2kdXVzXkqBSd+yvPbizsIHmS56+mjUBEKTKPg8bllHAU2kdXVzXkqBSd+yvPbizsIHmS56+mjUBEKTKPg8bllHAU2kdXVzXkqBSd+yvPbizsIHmS56+mjUBEKTKPg8bllHAU2kdXVzXkqBSd+yvPbizsIHmS56+mjUBEKTKPg8bllHAU2kdXVzXkqBSd+yvPbizsIHmS56+mjUBEKTKPg8bllHAU2kdXVzXkqBSd+yvPbizsIHmS56+mjUBEKTKPg8bllHAU2kdXVzXkqBSd+yvPbizsIHmS56+mjUBEKTKPg8bllHAU2kdXVzXkqBSd+yvPbizsIHmS56+mjUBEKTKPg8Q=='
            );
            // พยายามเล่นเสียง (บาง Browser อาจบล็อกถ้า user ยังไม่ได้คลิกอะไร)
            audio.volume = 0.5;
            audio.play().catch(function(e) {
                console.log("Audio play blocked by browser policy:", e);
            });

            // 2. Trigger Confetti
            var duration = 3 * 1000;
            var animationEnd = Date.now() + duration;
            var defaults = {
                startVelocity: 30,
                spread: 360,
                ticks: 60,
                zIndex: 9999
            };

            function randomInRange(min, max) {
                return Math.random() * (max - min) + min;
            }

            var interval = setInterval(function() {
                var timeLeft = animationEnd - Date.now();

                if (timeLeft <= 0) {
                    return clearInterval(interval);
                }

                var particleCount = 50 * (timeLeft / duration);

                // Play confetti from left and right
                confetti(Object.assign({}, defaults, {
                    particleCount,
                    origin: {
                        x: randomInRange(0.1, 0.3),
                        y: Math.random() - 0.2
                    }
                }));
                confetti(Object.assign({}, defaults, {
                    particleCount,
                    origin: {
                        x: randomInRange(0.7, 0.9),
                        y: Math.random() - 0.2
                    }
                }));
            }, 250);
        });
    </script>
@endsection
