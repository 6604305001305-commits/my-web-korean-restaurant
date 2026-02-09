@extends('layouts.app')

@section('title', 'รายละเอียดคำสั่งซื้อ #' . $order->order_number . ' - Han-Sang')

@section('styles')
    <style>
        :root {
            --card-radius: 16px;
        }

        /* --- Modern Header --- */
        .order-detail-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #2c3e50 100%);
            padding: 4rem 0 6rem;
            color: white;
            position: relative;
            margin-bottom: -4rem;
            /* Curved bottom effect */
            clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%);
        }

        /* --- Cards --- */
        .detail-card {
            background: white;
            border-radius: var(--card-radius);
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .detail-card:hover {
            transform: translateY(-5px);
        }

        .card-header-custom {
            background: #f8fafc;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #edf2f7;
            font-weight: 700;
            color: #2d3748;
            display: flex;
            align-items: center;
        }

        /* --- Timeline (Vertical Stepper) --- */
        .tracking-timeline {
            position: relative;
            padding: 1.5rem 1rem;
        }

        .tracking-timeline::before {
            content: '';
            position: absolute;
            left: 28px;
            /* Center of the icon */
            top: 30px;
            bottom: 30px;
            width: 2px;
            background: #e2e8f0;
            z-index: 0;
        }

        .tracking-step {
            position: relative;
            padding-left: 60px;
            padding-bottom: 2.5rem;
            z-index: 1;
        }

        .tracking-step:last-child {
            padding-bottom: 0;
        }

        .tracking-icon {
            position: absolute;
            left: 8px;
            top: 0;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: white;
            border: 3px solid #e2e8f0;
            color: #cbd5e0;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.4s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .tracking-step.completed .tracking-icon {
            background: #10b981;
            /* Success Green */
            border-color: #10b981;
            color: white;
        }

        .tracking-step.active .tracking-icon {
            background: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
            box-shadow: 0 0 0 4px rgba(var(--primary-rgb), 0.2);
            animation: pulse-ring 2s infinite;
        }

        @keyframes pulse-ring {
            0% {
                box-shadow: 0 0 0 0 rgba(var(--primary-rgb), 0.4);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(var(--primary-rgb), 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(var(--primary-rgb), 0);
            }
        }

        .step-content h6 {
            font-weight: 700;
            margin-bottom: 0.25rem;
            color: #4a5568;
        }

        .tracking-step.active .step-content h6 {
            color: var(--primary-color);
        }

        /* --- Order Items (Receipt Style) --- */
        .order-item-row {
            padding: 1rem 0;
            border-bottom: 1px dashed #e2e8f0;
            transition: background-color 0.2s;
        }

        .order-item-row:last-child {
            border-bottom: none;
        }

        .order-item-row:hover {
            background-color: #fdfdfd;
        }

        .price-summary-box {
            background-color: #f8fafc;
            border-radius: 12px;
            padding: 1.5rem;
            margin-top: 1rem;
        }
    </style>
@endsection

@section('content')
    <div class="order-detail-header">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="{{ route('orders.my-orders') }}"
                    class="btn btn-white bg-white bg-opacity-25 text-white border-0 hover-scale">
                    <i class="fas fa-arrow-left me-2"></i>ย้อนกลับ
                </a>

                @php
                    $statusBadge = ['class' => 'secondary', 'text' => 'Unknown'];
                    if ($order->status == 'pending') {
                        $statusBadge = ['class' => 'warning', 'text' => 'รอการตอบรับ'];
                    }
                    if ($order->status == 'confirmed') {
                        $statusBadge = ['class' => 'info', 'text' => 'ยืนยันแล้ว'];
                    }
                    if ($order->status == 'preparing') {
                        $statusBadge = ['class' => 'primary', 'text' => 'กำลังปรุงอาหาร'];
                    }
                    if ($order->status == 'ready') {
                        $statusBadge = ['class' => 'success', 'text' => 'พร้อมเสิร์ฟ/ส่ง'];
                    }
                    if ($order->status == 'completed') {
                        $statusBadge = ['class' => 'success', 'text' => 'เสร็จสิ้น'];
                    }
                    if ($order->status == 'cancelled') {
                        $statusBadge = ['class' => 'danger', 'text' => 'ยกเลิก'];
                    }
                @endphp
                <span class="badge bg-white text-{{ $statusBadge['class'] }} px-3 py-2 rounded-pill shadow-sm">
                    <i class="fas fa-circle small me-2"></i>{{ $statusBadge['text'] }}
                </span>
            </div>

            <div class="row align-items-end">
                <div class="col-md-8">
                    <small class="text-white opacity-75 text-uppercase ls-1">Order Number</small>
                    <h1 class="display-4 fw-bold mb-0" data-aos="fade-right">#{{ $order->order_number }}</h1>
                    <p class="text-white opacity-75 mt-2">
                        <i class="far fa-calendar-alt me-2"></i>สั่งเมื่อ: {{ $order->created_at->format('d M Y, H:i') }}
                    </p>
                </div>
                <div class="col-md-4 text-md-end" data-aos="fade-left">
                    <a href="{{ route('payments.receipt', $order->id) }}" target="_blank" class="btn btn-light shadow-sm">
                        <i class="fas fa-receipt me-2"></i>ดูใบเสร็จ
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container pb-5">
        <div class="row">

            <div class="col-lg-8">
                <div class="detail-card" data-aos="fade-up">
                    <div class="card-header-custom">
                        <i class="fas fa-utensils me-2 text-primary"></i> รายการอาหารที่สั่ง
                    </div>
                    <div class="p-4">
                        @foreach ($order->orderItems as $item)
                            <div class="order-item-row d-flex justify-content-between align-items-start">
                                <div class="d-flex">
                                    <div class="me-3">
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center text-primary fw-bold"
                                            style="width: 40px; height: 40px;">
                                            {{ $item->quantity }}x
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1 text-dark">{{ $item->menuItem->name }}</h6>
                                        <small class="text-muted">{{ $item->menuItem->name_en ?? '' }}</small>
                                        @if ($item->special_instructions)
                                            <div class="mt-1 text-muted small fst-italic">
                                                <i class="fas fa-pen me-1 text-warning"></i>
                                                {{ $item->special_instructions }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="text-end fw-bold text-dark">
                                    ฿{{ number_format($item->subtotal, 2) }}
                                </div>
                            </div>
                        @endforeach

                        <div class="price-summary-box">
                            <div class="d-flex justify-content-between mb-2 text-muted">
                                <span>รวมค่าอาหาร</span>
                                <span>฿{{ number_format($order->subtotal, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 text-muted">
                                <span>ภาษี (VAT 7%)</span>
                                <span>฿{{ number_format($order->tax, 2) }}</span>
                            </div>
                            @if ($order->delivery_fee > 0)
                                <div class="d-flex justify-content-between mb-3 text-muted">
                                    <span>ค่าจัดส่ง</span>
                                    <span>฿{{ number_format($order->delivery_fee, 2) }}</span>
                                </div>
                            @endif
                            <hr class="my-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold h5 mb-0">ยอดสุทธิ</span>
                                <span class="fw-bold h4 text-primary mb-0">฿{{ number_format($order->total, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="detail-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-header-custom">
                        <i class="fas fa-address-card me-2 text-primary"></i> ข้อมูลการจัดส่ง/ผู้สั่ง
                    </div>
                    <div class="p-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <small class="text-muted text-uppercase fw-bold ls-1">ผู้สั่ง</small>
                                <p class="mb-0 fw-bold mt-1">{{ $order->customer_name }}</p>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted text-uppercase fw-bold ls-1">เบอร์โทรศัพท์</small>
                                <p class="mb-0 fw-bold mt-1">{{ $order->customer_phone }}</p>
                            </div>
                            @if ($order->delivery_address)
                                <div class="col-12">
                                    <small class="text-muted text-uppercase fw-bold ls-1">ที่อยู่จัดส่ง</small>
                                    <div class="d-flex mt-1">
                                        <i class="fas fa-map-marker-alt text-danger me-2 mt-1"></i>
                                        <p class="mb-0 fw-bold">{{ $order->delivery_address }}</p>
                                    </div>
                                </div>
                            @endif
                            @if ($order->notes)
                                <div class="col-12">
                                    <div class="alert alert-warning border-0 bg-warning bg-opacity-10 mb-0">
                                        <i class="fas fa-sticky-note me-2"></i>
                                        <strong>หมายเหตุถึงร้าน:</strong> {{ $order->notes }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">

                <div class="detail-card" data-aos="fade-left">
                    <div class="card-header-custom">
                        <i class="fas fa-truck me-2 text-primary"></i> สถานะคำสั่งซื้อ
                    </div>
                    <div class="tracking-timeline">
                        <div
                            class="tracking-step {{ in_array($order->status, ['pending', 'confirmed', 'preparing', 'ready', 'completed']) ? 'completed' : '' }}">
                            <div class="tracking-icon">
                                <i class="fas fa-file-invoice"></i>
                            </div>
                            <div class="step-content">
                                <h6>สั่งซื้อเรียบร้อย</h6>
                                <small class="text-muted">{{ $order->created_at->format('H:i') }} น.</small>
                            </div>
                        </div>

                        <div
                            class="tracking-step {{ in_array($order->status, ['confirmed', 'preparing', 'ready', 'completed']) ? 'completed' : ($order->status == 'pending' ? 'active' : '') }}">
                            <div class="tracking-icon">
                                <i class="fas fa-store"></i>
                            </div>
                            <div class="step-content">
                                <h6>ร้านรับออเดอร์</h6>
                                <small class="text-muted">กำลังตรวจสอบ</small>
                            </div>
                        </div>

                        <div
                            class="tracking-step {{ in_array($order->status, ['preparing', 'ready', 'completed']) ? 'completed' : ($order->status == 'confirmed' ? 'active' : '') }}">
                            <div class="tracking-icon">
                                <i class="fas fa-fire-alt"></i>
                            </div>
                            <div class="step-content">
                                <h6>กำลังปรุงอาหาร</h6>
                                <small class="text-muted">เชฟกำลังดำเนินการ</small>
                            </div>
                        </div>

                        <div
                            class="tracking-step {{ in_array($order->status, ['ready', 'completed']) ? 'completed' : ($order->status == 'preparing' ? 'active' : '') }}">
                            <div class="tracking-icon">
                                @if ($order->order_type == 'online')
                                    <i class="fas fa-motorcycle"></i>
                                @else
                                    <i class="fas fa-bell"></i>
                                @endif
                            </div>
                            <div class="step-content">
                                <h6>{{ $order->order_type == 'online' ? 'กำลังจัดส่ง' : 'พร้อมเสิร์ฟ' }}</h6>
                                <small class="text-muted">อร่อยแน่นอน!</small>
                            </div>
                        </div>

                        <div
                            class="tracking-step {{ $order->status == 'completed' ? 'completed' : ($order->status == 'ready' ? 'active' : '') }}">
                            <div class="tracking-icon">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="step-content">
                                <h6>เสร็จสิ้น</h6>
                                <small class="text-muted">ขอบคุณที่ใช้บริการ</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="detail-card" data-aos="fade-left" data-aos-delay="100">
                    <div class="card-header-custom">
                        <i class="fas fa-wallet me-2 text-primary"></i> การชำระเงิน
                    </div>
                    <div class="p-4 text-center">
                        @if ($order->payment && $order->payment->payment_status == 'paid')
                            <div class="mb-3">
                                <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="fw-bold text-success">ชำระเงินเรียบร้อย</h5>
                            <p class="text-muted small">
                                ผ่าน {{ $order->payment->payment_method }}
                            </p>
                            <a href="{{ route('payments.receipt', $order->id) }}" target="_blank"
                                class="btn btn-outline-secondary btn-sm w-100 mt-2">
                                <i class="fas fa-file-invoice me-2"></i>ดูใบเสร็จรับเงิน
                            </a>
                        @else
                            <div class="mb-3">
                                <i class="fas fa-exclamation-circle text-warning" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="fw-bold text-dark">รอการชำระเงิน</h5>
                            <p class="text-muted small mb-3">กรุณาชำระเงินเพื่อดำเนินการต่อ</p>

                            @if ($order->status != 'cancelled')
                                <a href="{{ route('payments.show', $order->id) }}"
                                    class="btn btn-primary w-100 shadow-sm pulse-button">
                                    <i class="fas fa-credit-card me-2"></i>ชำระเงินตอนนี้
                                </a>
                            @endif
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
