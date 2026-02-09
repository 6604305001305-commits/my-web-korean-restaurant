@extends('layouts.admin')

@section('title', 'รายละเอียดคำสั่งซื้อ #' . $order->order_number . ' - Han-Sang')

@section('styles')
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        :root {
            --primary: #6366f1; /* Indigo */
            --primary-dark: #4f46e5;
            --secondary: #64748b;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #0ea5e9;
            --bg-body: #f0f2f5;
            --card-bg: rgba(255, 255, 255, 0.85); /* Glass effect */
            --card-radius: 24px;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg-body);
            /* สร้างพื้นหลังให้ดูมีมิติด้วย Radial Gradient แบบซับซ้อน */
            background-image: 
                radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(16, 185, 129, 0.1) 0px, transparent 50%);
            background-attachment: fixed;
            color: #1e293b;
            overflow-x: hidden;
        }

        /* --- GLASSMORPHISM CARD STYLE --- */
        .glass-card {
            background: var(--card-bg);
            backdrop-filter: blur(20px); /* เอฟเฟกต์กระจกฝ้า */
            -webkit-backdrop-filter: blur(20px);
            border-radius: var(--card-radius);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 
                0 10px 30px -5px rgba(0, 0, 0, 0.05),
                0 5px 15px -5px rgba(0, 0, 0, 0.02),
                inset 0 0 0 1px rgba(255, 255, 255, 0.2);
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); /* Bouncy transition */
            margin-bottom: 2rem;
        }
        .glass-card:hover {
            transform: translateY(-5px) scale(1.01);
            box-shadow: 0 20px 40px -5px rgba(99, 102, 241, 0.15);
            border-color: rgba(99, 102, 241, 0.3);
        }

        .card-header-custom {
            padding: 1.5rem 2rem;
            background: rgba(255, 255, 255, 0.6);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            font-weight: 700;
            font-size: 1.1rem;
            display: flex; align-items: center;
            color: var(--primary-dark);
        }
        .card-header-custom i { margin-right: 12px; font-size: 1.25rem; }

        /* --- HEADER HERO SECTION --- */
        .hero-header {
            padding: 3rem 0;
            position: relative;
        }
        .back-btn-modern {
            width: 50px; height: 50px;
            display: flex; align-items: center; justify-content: center;
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            color: var(--secondary);
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            border: 1px solid rgba(255,255,255,1);
        }
        .back-btn-modern:hover {
            background: var(--primary); color: white;
            transform: translateX(-5px) rotate(-10deg);
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.3);
        }
        .order-number-title {
            font-size: 3rem; font-weight: 800;
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--info) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -1px;
            margin: 0.5rem 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1); /* Subtle shadow for depth */
        }
        
        /* Status Badge Pro */
        .status-badge-pro {
            padding: 0.6rem 1.2rem;
            border-radius: 30px;
            font-weight: 600;
            display: inline-flex; align-items: center; gap: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255,255,255,0.3);
            position: relative; overflow: hidden;
        }
        /* Add a subtle shine effect */
        .status-badge-pro::after {
            content: ''; position: absolute; top: -50%; left: -60%; width: 20%; height: 200%;
            background: rgba(255,255,255,0.4); transform: rotate(30deg);
            animation: shine-pass 4s infinite ease-in-out;
        }
        @keyframes shine-pass {
            0% { left: -60%; } 20% { left: 150%; } 100% { left: 150%; }
        }

        /* --- ORDER ITEMS LIST --- */
        .item-row-modern {
            padding: 1.5rem;
            margin: 0.75rem 1.5rem;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: space-between;
            transition: all 0.3s;
            border: 1px solid transparent;
        }
        .item-row-modern:hover {
            background: white;
            transform: scale(1.02);
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
            border-color: var(--primary-dark);
        }
        .item-qty-box {
            width: 45px; height: 45px;
            background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
            color: var(--primary-dark);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 1.1rem;
            margin-right: 1.2rem;
            box-shadow: inset 0 2px 4px rgba(255,255,255,1), 0 4px 8px rgba(99, 102, 241, 0.15);
        }

        /* --- ADVANCED TIMELINE --- */
        .timeline-advanced {
            position: relative;
            padding: 2rem 1rem;
        }
        /* เส้นพื้นหลัง */
        .timeline-advanced::before {
            content: ''; position: absolute; left: 30px; top: 0; bottom: 0;
            width: 4px; background: #e2e8f0; border-radius: 4px;
        }
        /* เส้น Progress สีวิ่งๆ */
        .timeline-progress-bar {
            position: absolute; left: 30px; top: 0; width: 4px;
            background: linear-gradient(to bottom, var(--primary), var(--success));
            border-radius: 4px; transition: height 1s ease-in-out;
            box-shadow: 0 0 15px var(--primary);
        }

        .timeline-step {
            position: relative; padding-left: 70px; margin-bottom: 2.5rem; z-index: 2;
        }
        .timeline-step:last-child { margin-bottom: 0; }

        .timeline-icon-box {
            position: absolute; left: 0; top: 0;
            width: 64px; height: 64px;
            border-radius: 50%;
            background: white;
            border: 4px solid #f1f5f9;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem; color: #cbd5e0;
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1); /* Pop effect */
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        /* Active & Completed States */
        .timeline-step.completed .timeline-icon-box {
            background: var(--success); border-color: #d1fae5; color: white;
            transform: scale(1.1);
        }
        .timeline-step.active .timeline-icon-box {
            background: var(--primary); border-color: #e0e7ff; color: white;
            transform: scale(1.2);
            box-shadow: 0 0 0 8px rgba(99, 102, 241, 0.2);
        }
        /* Ripple Effect for active step */
        .timeline-step.active .timeline-icon-box::after {
            content: ''; position: absolute; top: -5px; left: -5px; right: -5px; bottom: -5px;
            border-radius: 50%; border: 2px solid var(--primary);
            animation: ripple 2s infinite;
            opacity: 0;
        }
        @keyframes ripple {
            0% { transform: scale(1); opacity: 0.8; }
            100% { transform: scale(2); opacity: 0; }
        }

        /* --- ANIMATIONS --- */
        /* ใช้ Animate.css class แทน (animate__fadeInUp, animate__delay-1s) */
        
        /* Floating Animation for main cards on load */
        .float-in { animation: floatUp 0.8s cubic-bezier(0.25, 0.8, 0.25, 1) forwards; opacity: 0; transform: translateY(30px); }
        @keyframes floatUp { to { opacity: 1; transform: translateY(0); } }
        
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }

    </style>
@endsection

@section('content')
    <div class="hero-header animate__animated animate__fadeIn">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="{{ route('admin.orders.index') }}" class="back-btn-modern" data-bs-toggle="tooltip" title="กลับหน้ารายการ">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div class="d-flex gap-3">
                     <button class="btn btn-white shadow-sm rounded-pill px-4 fw-bold text-primary hover-scale">
                        <i class="fas fa-print me-2"></i>Print Invoice
                    </button>
                    <a href="{{ route('payments.receipt', $order->id) }}" target="_blank" 
                       class="btn btn-primary shadow-lg rounded-pill px-4 fw-bold hover-scale">
                        <i class="fas fa-receipt me-2"></i>ดูใบเสร็จ
                    </a>
                </div>
            </div>

            <div class="row align-items-end">
                <div class="col-lg-7 animate__animated animate__fadeInLeft animate__delay-1s">
                    <small class="text-uppercase ls-2 fw-bold text-primary mb-2 d-block">Order Details</small>
                    <h1 class="order-number-title">#{{ $order->order_number }}</h1>
                    
                    <div class="d-flex align-items-center gap-3 mt-4">
                        @php
                            $statusData = match($order->status) {
                                'pending' => ['bg' => 'bg-warning', 'icon' => 'fa-clock', 'text' => 'รอการยืนยัน'],
                                'confirmed' => ['bg' => 'bg-info', 'icon' => 'fa-clipboard-check', 'text' => 'รับออเดอร์แล้ว'],
                                'preparing' => ['bg' => 'bg-primary', 'icon' => 'fa-fire-alt', 'text' => 'กำลังปรุงอาหาร'],
                                'ready' => ['bg' => 'bg-success', 'icon' => 'fa-bell', 'text' => 'พร้อมเสิร์ฟ/ส่ง'],
                                'completed' => ['bg' => 'bg-success', 'icon' => 'fa-check-circle', 'text' => 'เสร็จสิ้น'],
                                'cancelled' => ['bg' => 'bg-danger', 'icon' => 'fa-times-circle', 'text' => 'ยกเลิก'],
                                default => ['bg' => 'bg-secondary', 'icon' => 'fa-question', 'text' => 'ไม่ทราบสถานะ'],
                            };
                        @endphp
                        <span class="status-badge-pro {{ $statusData['bg'] }} text-white bg-opacity-75 bg-gradient p-3 fs-5">
                            <i class="fas {{ $statusData['icon'] }} fa-lg"></i> {{ $statusData['text'] }}
                        </span>

                        <div class="d-flex flex-column ms-3 border-start ps-3">
                            <span class="text-muted small fw-bold"><i class="far fa-calendar-alt me-1 text-primary"></i> วันที่สั่งซื้อ</span>
                            <span class="fw-bold fs-5">{{ $order->created_at->format('d M Y, H:i') }} น.</span>
                        </div>
                    </div>
                </div>
                
                 <div class="col-lg-5 mt-5 mt-lg-0 animate__animated animate__fadeInRight animate__delay-1s">
                     <div class="glass-card p-4" style="--card-bg: rgba(255,255,255,0.5);">
                         <h6 class="text-uppercase fw-bold text-primary ls-1 mb-3">Order Progress</h6>
                         @php
                             $progress = 0;
                             if(in_array($order->status, ['confirmed'])) $progress = 25;
                             if(in_array($order->status, ['preparing'])) $progress = 50;
                             if(in_array($order->status, ['ready'])) $progress = 75;
                             if(in_array($order->status, ['completed'])) $progress = 100;
                         @endphp
                        <div class="progress" style="height: 12px; border-radius: 10px; background: #e0e7ff; box-shadow: inset 0 2px 5px rgba(0,0,0,0.1);">
                            <div class="progress-bar bg-primary bg-gradient progress-bar-striped progress-bar-animated" 
                                 role="progressbar" style="width: {{ $progress }}%; border-radius: 10px;"></div>
                        </div>
                        <div class="d-flex justify-content-between mt-2 text-muted small fw-bold">
                            <span>ได้รับ</span>
                            <span>ปรุง</span>
                            <span>พร้อม</span>
                            <span>เสร็จสิ้น</span>
                        </div>
                     </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-5">
        <div class="row g-5">
            
            <div class="col-xl-8">
                
                <div class="glass-card float-in delay-1">
                    <div class="card-header-custom">
                        <i class="fas fa-utensils text-primary"></i> รายการอาหารที่สั่ง
                        <span class="badge bg-primary rounded-pill ms-auto fs-6 px-3">{{ $order->orderItems->count() }} รายการ</span>
                    </div>
                    <div class="py-3">
                        @foreach ($order->orderItems as $item)
                            <div class="item-row-modern animate__animated animate__fadeInUp">
                                <div class="d-flex align-items-center">
                                    <div class="item-qty-box shadow-sm">
                                        {{ $item->quantity }}
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-1 text-dark">{{ $item->menuItem->name }}</h5>
                                        <small class="text-muted fw-medium">{{ $item->menuItem->name_en ?? '' }}</small>
                                        @if($item->special_instructions)
                                            <div class="mt-2 d-inline-flex align-items-center bg-warning bg-opacity-10 text-warning px-3 py-1 rounded-pill small fw-bold">
                                                <i class="fas fa-pen me-2"></i>{{ $item->special_instructions }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="text-end">
                                    <span class="fs-5 fw-bolder text-primary">฿{{ number_format($item->subtotal, 2) }}</span>
                                    <small class="d-block text-muted">฿{{ number_format($item->price, 2) }} / ชิ้น</small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="p-4 bg-white bg-opacity-50 border-top border-white">
                        <div class="row justify-content-end">
                            <div class="col-md-6">
                                <div class="d-flex justify-content-between mb-2 text-secondary">
                                    <span>รวมค่าอาหาร</span> <span class="fw-bold">฿{{ number_format($order->subtotal, 2) }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2 text-secondary">
                                    <span>ภาษี (VAT 7%)</span> <span class="fw-bold">฿{{ number_format($order->tax, 2) }}</span>
                                </div>
                                @if($order->delivery_fee > 0)
                                <div class="d-flex justify-content-between mb-3 text-secondary">
                                    <span>ค่าจัดส่ง</span> <span class="fw-bold">฿{{ number_format($order->delivery_fee, 2) }}</span>
                                </div>
                                @endif
                                
                                <div class="glass-card p-3 mt-3 d-flex justify-content-between align-items-center bg-primary bg-opacity-10 border-primary border-opacity-25 mb-0">
                                    <span class="h5 mb-0 fw-bold text-primary">ยอดสุทธิ</span>
                                    <span class="h3 mb-0 fw-bolder text-primary">฿{{ number_format($order->total, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="glass-card float-in delay-2">
                     <div class="card-header-custom">
                        <i class="fas fa-address-card text-info"></i> ข้อมูลลูกค้า & การจัดส่ง
                    </div>
                    <div class="p-4p-lg-5">
                         <div class="row g-4">
                            <div class="col-md-6 d-flex">
                                <div class="bg-white bg-opacity-60 p-4 rounded-4 w-100 border border-white shadow-sm d-flex align-items-start gap-3">
                                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary">
                                        <i class="fas fa-user fa-2x"></i>
                                    </div>
                                    <div>
                                        <small class="text-uppercase fw-bold text-primary ls-1">ผู้สั่ง</small>
                                        <h5 class="fw-bold mb-1">{{ $order->customer_name }}</h5>
                                        <p class="mb-0 fw-medium text-secondary"><i class="fas fa-phone-alt me-2"></i>{{ $order->customer_phone }}</p>
                                    </div>
                                </div>
                            </div>
                             <div class="col-md-6 d-flex">
                                 <div class="bg-white bg-opacity-60 p-4 rounded-4 w-100 border border-white shadow-sm d-flex align-items-center gap-3">
                                     <div class="bg-info bg-opacity-10 p-3 rounded-circle text-info">
                                         @if($order->order_type == 'dine_in') <i class="fas fa-chair fa-2x"></i> @else <i class="fas fa-motorcycle fa-2x"></i> @endif
                                     </div>
                                     <div>
                                         <small class="text-uppercase fw-bold text-info ls-1">ประเภท</small>
                                         <h5 class="fw-bold mb-0">
                                             {{ $order->order_type == 'dine_in' ? 'ทานที่ร้าน' : 'เดลิเวอรี่' }}
                                             @if($order->table) <span class="badge bg-info ms-2">โต๊ะ {{ $order->table->number }}</span> @endif
                                         </h5>
                                     </div>
                                 </div>
                            </div>

                            @if($order->delivery_address)
                            <div class="col-12 animate__animated animate__fadeInUp">
                                <label class="fw-bold text-secondary mb-2 ps-1">ที่อยู่จัดส่ง</label>
                                <div class="bg-white p-3 rounded-4 border border-white shadow-sm d-flex align-items-start gap-3">
                                    <i class="fas fa-map-marker-alt text-danger fa-lg mt-1"></i>
                                    <p class="mb-0 fw-bold fs-5 text-dark flex-fill">{{ $order->delivery_address }}</p>
                                </div>
                            </div>
                            @endif

                            @if($order->notes)
                            <div class="col-12 animate__animated animate__fadeInUp animate__delay-1s">
                                <div class="alert alert-warning glass-card border-warning mb-0 d-flex align-items-start gap-3" style="--card-bg: rgba(255, 247, 237, 0.9);">
                                    <i class="fas fa-comment-dots fa-2x text-warning mt-1"></i>
                                    <div>
                                        <h6 class="fw-bold text-warning-dark mb-1">หมายเหตุถึงร้าน:</h6>
                                        <p class="mb-0 fw-medium">{{ $order->notes }}</p>
                                    </div>
                                </div>
                            </div>
                            @endif
                         </div>
                    </div>
                </div>

            </div>
            
            <div class="col-xl-4">
                
                <div class="glass-card float-in delay-3 overflow-visible" style="z-index: 10;">
                    <div class="card-header-custom bg-primary bg-opacity-10 text-primary border-primary border-opacity-25">
                        <i class="fas fa-route fa-lg"></i> การติดตามสถานะ
                    </div>
                    <div class="p-4">
                        <div class="timeline-advanced">
                             @php
                                $progressHeight = '0%';
                                if(in_array($order->status, ['confirmed'])) $progressHeight = '25%';
                                if(in_array($order->status, ['preparing'])) $progressHeight = '50%';
                                if(in_array($order->status, ['ready'])) $progressHeight = '75%';
                                if(in_array($order->status, ['completed'])) $progressHeight = '100%';
                            @endphp
                            <div class="timeline-progress-bar" style="height: {{ $progressHeight }};"></div>

                            <div class="timeline-step {{ in_array($order->status, ['pending', 'confirmed', 'preparing', 'ready', 'completed']) ? 'completed' : '' }}">
                                <div class="timeline-icon-box">
                                    <i class="fas fa-file-invoice"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">สั่งซื้อเรียบร้อย</h6>
                                    <small class="text-muted fw-bold">{{ $order->created_at->format('H:i') }} น.</small>
                                </div>
                            </div>
                            
                            <div class="timeline-step {{ in_array($order->status, ['confirmed', 'preparing', 'ready', 'completed']) ? 'completed' : ($order->status == 'pending' ? 'active' : '') }}">
                                <div class="timeline-icon-box">
                                    <i class="fas fa-store"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">ร้านรับออเดอร์</h6>
                                    <small class="text-muted">กำลังตรวจสอบรายการ</small>
                                </div>
                            </div>

                            <div class="timeline-step {{ in_array($order->status, ['preparing', 'ready', 'completed']) ? 'completed' : ($order->status == 'confirmed' ? 'active' : '') }}">
                                <div class="timeline-icon-box">
                                    <i class="fas fa-fire-alt animate__animated animate__headShake animate__infinite animate__slower"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">กำลังปรุงอาหาร</h6>
                                    <small class="text-muted">เชฟกำลังดำเนินการอย่างตั้งใจ</small>
                                </div>
                            </div>

                            <div class="timeline-step {{ in_array($order->status, ['ready', 'completed']) ? 'completed' : ($order->status == 'preparing' ? 'active' : '') }}">
                                <div class="timeline-icon-box">
                                     @if($order->order_type == 'online') <i class="fas fa-motorcycle"></i> @else <i class="fas fa-bell"></i> @endif
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">{{ $order->order_type == 'online' ? 'กำลังจัดส่ง' : 'พร้อมเสิร์ฟ' }}</h6>
                                    <small class="text-muted">เตรียมความอร่อยไปส่งถึงมือ</small>
                                </div>
                            </div>

                            <div class="timeline-step {{ $order->status == 'completed' ? 'completed' : ($order->status == 'ready' ? 'active' : '') }}">
                                <div class="timeline-icon-box">
                                    <i class="fas fa-check-double"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">เสร็จสิ้น</h6>
                                    <small class="text-muted">ขอบคุณที่ใช้บริการ</small>
                                </div>
                            </div>
                        </div>

                        <div class="glass-card p-4 mt-4 mb-0 border-primary" style="--card-bg: rgba(240, 245, 255, 0.8);">
                            <h6 class="fw-bold text-primary mb-3"><i class="fas fa-cog me-2"></i>จัดการสถานะ (Admin)</h6>
                            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                                @csrf @method('PUT')
                                <div class="input-group shadow-sm">
                                    <select name="status" class="form-select form-select-lg fw-bold border-0" style="border-radius: 16px 0 0 16px;">
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>🟡 รอการยืนยัน</option>
                                        <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>🔵 รับออเดอร์</option>
                                        <option value="preparing" {{ $order->status == 'preparing' ? 'selected' : '' }}>🔥 กำลังปรุง</option>
                                        <option value="ready" {{ $order->status == 'ready' ? 'selected' : '' }}>🔔 พร้อมเสิร์ฟ</option>
                                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>✅ เสร็จสิ้น</option>
                                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>❌ ยกเลิก</option>
                                    </select>
                                    <button class="btn btn-primary px-4 fw-bold" type="submit" style="border-radius: 0 16px 16px 0;">
                                        บันทึก
                                    </button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>

                <div class="glass-card float-in delay-3">
                    <div class="card-header-custom">
                        <i class="fas fa-wallet text-success"></i> สถานะการชำระเงิน
                    </div>
                    <div class="p-5 text-center">
                        @if($order->payment && $order->payment->payment_status == 'paid')
                            <div class="mb-3 animate__animated animate__bounceIn">
                                <div class="d-inline-block p-4 bg-success bg-opacity-10 rounded-circle text-success shadow-sm" style="box-shadow: 0 0 30px rgba(16, 185, 129, 0.3) !important;">
                                    <i class="fas fa-check-circle fa-5x"></i>
                                </div>
                            </div>
                            <h3 class="fw-bolder text-success mb-1">ชำระเงินเรียบร้อย</h3>
                            <p class="text-muted fw-bold mb-4">ผ่านช่องทาง: {{ strtoupper($order->payment->payment_method) }}</p>
                            
                             @if($order->payment->payment_method == 'bank_transfer')
                                <button class="btn btn-outline-success rounded-pill px-4 hover-scale">
                                    <i class="fas fa-image me-2"></i>ดูสลิปโอนเงิน
                                </button>
                            @endif

                        @else
                            <div class="mb-3 animate__animated animate__headShake animate__infinite animate__slower">
                                 <div class="d-inline-block p-4 bg-warning bg-opacity-10 rounded-circle text-warning shadow-sm" style="box-shadow: 0 0 30px rgba(245, 158, 11, 0.3) !important;">
                                    <i class="fas fa-clock fa-5x"></i>
                                </div>
                            </div>
                            <h3 class="fw-bolder text-dark mb-1">รอการชำระเงิน</h3>
                            <p class="text-muted fw-bold mb-4 fs-5">ยอดที่ต้องชำระ: <span class="text-primary">฿{{ number_format($order->total, 2) }}</span></p>
                            
                            @if($order->status != 'cancelled')
                                <a href="{{ route('payments.show', $order->id) }}" class="btn btn-primary w-100 btn-lg rounded-pill fw-bold shadow-lg hover-scale animate__animated animate__pulse animate__infinite">
                                    ไปหน้าแจ้งชำระเงิน <i class="fas fa-chevron-right ms-2"></i>
                                </a>
                            @endif
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // เพิ่ม Tooltip (ถ้าใช้ Bootstrap 5)
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>
@endpush