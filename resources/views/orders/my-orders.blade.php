@extends('layouts.app')

@section('title', 'คำสั่งซื้อของฉัน - Han-Sang Korean Restaurant')

@section('styles')
    <style>
        :root {
            --card-radius: 20px;
            --primary-light: rgba(var(--primary-rgb), 0.1);
        }

        /* --- Page Header --- */
        .orders-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #2c3e50 100%);
            padding: 4rem 0 5rem;
            color: white;
            position: relative;
            margin-bottom: -3rem;
            /* Overlay Effect */
            border-bottom-left-radius: 50px;
            border-bottom-right-radius: 50px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        /* --- Order Card --- */
        .order-card {
            background: white;
            border-radius: var(--card-radius);
            border: none;
            box-shadow: 0 10px 30px rgba(149, 157, 165, 0.1);
            margin-bottom: 2rem;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
        }

        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(149, 157, 165, 0.2);
        }

        .order-card-header {
            background: #fff;
            padding: 1.5rem 2rem;
            border-bottom: 1px solid #edf2f7;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        /* --- Status Stepper (Timeline) --- */
        .status-timeline {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            margin: 2rem 0;
            padding: 0 1rem;
        }

        .status-timeline::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 3px;
            background: #e9ecef;
            z-index: 0;
        }

        .status-step {
            position: relative;
            z-index: 1;
            text-align: center;
            width: 80px;
        }

        .step-icon {
            width: 35px;
            height: 35px;
            background: #e9ecef;
            color: #adb5bd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.5rem;
            transition: all 0.3s ease;
            border: 3px solid #fff;
        }

        .status-step.active .step-icon {
            background: var(--primary-color);
            color: white;
            transform: scale(1.1);
            box-shadow: 0 0 0 4px rgba(var(--primary-rgb), 0.1);
        }

        .status-step.completed .step-icon {
            background: #198754;
            /* Success Green */
            color: white;
        }

        .step-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: #adb5bd;
            transition: color 0.3s ease;
        }

        .status-step.active .step-label,
        .status-step.completed .step-label {
            color: var(--dark-color);
        }

        /* --- Item List --- */
        .order-item-list {
            background-color: #f8fafc;
            border-radius: 12px;
            padding: 1.25rem;
        }

        .item-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px dashed #e2e8f0;
        }

        .item-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .item-row:first-child {
            padding-top: 0;
        }

        /* --- Price Summary Box --- */
        .price-summary {
            background: linear-gradient(145deg, #ffffff, #f8fafc);
            padding: 1.5rem;
            border-radius: 16px;
            border: 1px solid #edf2f7;
            height: 100%;
        }

        .badge-soft-primary {
            background-color: rgba(var(--primary-rgb), 0.1);
            color: var(--primary-color);
        }

        /* Empty State */
        .empty-state-icon {
            width: 120px;
            height: 120px;
            background: #f8fafc;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            color: #cbd5e0;
            font-size: 4rem;
        }
    </style>
@endsection

@section('content')
    <div class="orders-header">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-3" data-aos="fade-down">
                <i class="fas fa-history me-3 text-warning"></i>ประวัติคำสั่งซื้อ
            </h1>
            <p class="lead mb-0 opacity-75" data-aos="fade-up" data-aos-delay="100">
                รายการอาหารและสถานะการจัดส่งทั้งหมดของคุณ
            </p>
        </div>
    </div>

    <div class="container pb-5" style="margin-top: -2rem;">
        @if ($orders->count() > 0)
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    @foreach ($orders as $index => $order)
                        <div class="order-card" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">

                            <div class="order-card-header">
                                <div class="d-flex align-items-center">
                                    <div class="bg-light p-3 rounded-circle me-3 text-primary">
                                        <i class="fas fa-receipt fa-lg"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-0 text-dark">#{{ $order->order_number }}</h5>
                                        <small class="text-muted">
                                            <i class="far fa-clock me-1"></i>{{ $order->created_at->format('d M Y, H:i') }}
                                        </small>
                                    </div>
                                </div>
                                <div class="text-end">
                                    @php
                                        $statusColor = 'secondary';
                                        $statusText = 'ไม่ทราบสถานะ';
                                        if ($order->status == 'pending') {
                                            $statusColor = 'warning';
                                            $statusText = 'รอร้านตอบรับ';
                                        } elseif ($order->status == 'confirmed') {
                                            $statusColor = 'info';
                                            $statusText = 'รับออเดอร์แล้ว';
                                        } elseif ($order->status == 'preparing') {
                                            $statusColor = 'primary';
                                            $statusText = 'กำลังปรุง';
                                        } elseif ($order->status == 'ready') {
                                            $statusColor = 'success';
                                            $statusText = 'พร้อมเสิร์ฟ/ส่ง';
                                        } elseif ($order->status == 'completed') {
                                            $statusColor = 'secondary';
                                            $statusText = 'เสร็จสิ้น';
                                        } elseif ($order->status == 'cancelled') {
                                            $statusColor = 'danger';
                                            $statusText = 'ยกเลิก';
                                        }
                                    @endphp
                                    <span
                                        class="badge rounded-pill bg-{{ $statusColor }} bg-opacity-10 text-{{ $statusColor }} px-3 py-2 fs-6">
                                        {{ $statusText }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-4">
                                @if ($order->status != 'cancelled' && $order->status != 'completed')
                                    <div class="status-timeline px-4 d-none d-md-flex">
                                        <div
                                            class="status-step {{ in_array($order->status, ['pending', 'confirmed', 'preparing', 'ready']) ? 'completed' : '' }}">
                                            <div class="step-icon"><i class="fas fa-file-alt"></i></div>
                                            <div class="step-label">สั่งซื้อ</div>
                                        </div>

                                        <div
                                            class="status-step {{ in_array($order->status, ['confirmed', 'preparing', 'ready']) ? 'completed' : ($order->status == 'pending' ? 'active' : '') }}">
                                            <div class="step-icon"><i class="fas fa-user-check"></i></div>
                                            <div class="step-label">รับออเดอร์</div>
                                        </div>

                                        <div
                                            class="status-step {{ in_array($order->status, ['preparing', 'ready']) ? 'completed' : ($order->status == 'confirmed' ? 'active' : '') }}">
                                            <div class="step-icon"><i class="fas fa-fire-alt"></i></div>
                                            <div class="step-label">กำลังปรุง</div>
                                        </div>

                                        <div
                                            class="status-step {{ in_array($order->status, ['ready']) ? 'completed' : ($order->status == 'preparing' ? 'active' : '') }}">
                                            <div class="step-icon"><i class="fas fa-utensils"></i></div>
                                            <div class="step-label">พร้อมทาน</div>
                                        </div>
                                    </div>
                                    <hr class="d-none d-md-block my-4 text-muted opacity-25">
                                @endif

                                <div class="row g-4">
                                    <div class="col-lg-7">
                                        <h6 class="fw-bold text-uppercase text-muted small mb-3 ls-1">รายการอาหาร</h6>
                                        <div class="order-item-list">
                                            @foreach ($order->orderItems->take(3) as $item)
                                                <div class="item-row">
                                                    <div class="d-flex align-items-center">
                                                        <div class="badge bg-white text-dark border me-3 rounded-circle"
                                                            style="width: 25px; height: 25px; display: flex; align-items: center; justify-content: center;">
                                                            {{ $item->quantity }}
                                                        </div>
                                                        <div>
                                                            <span
                                                                class="fw-bold text-dark">{{ $item->menuItem->name }}</span>
                                                            @if ($item->special_instructions)
                                                                <div class="text-muted small fst-italic">
                                                                    <i
                                                                        class="fas fa-pen me-1 text-warning"></i>{{ $item->special_instructions }}
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="fw-bold text-dark">
                                                        ฿{{ number_format($item->subtotal, 2) }}
                                                    </div>
                                                </div>
                                            @endforeach

                                            @if ($order->orderItems->count() > 3)
                                                <div class="text-center mt-3 pt-2 border-top border-dashed">
                                                    <a href="{{ route('orders.show', $order->id) }}"
                                                        class="text-decoration-none small fw-bold text-primary">
                                                        ดูรายการที่เหลืออีก {{ $order->orderItems->count() - 3 }} รายการ <i
                                                            class="fas fa-chevron-right ms-1"></i>
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-lg-5">
                                        <div class="price-summary d-flex flex-column justify-content-between h-100">
                                            <div>
                                                <h6 class="fw-bold text-uppercase text-muted small mb-3 ls-1">สรุปยอดชำระ
                                                </h6>

                                                <div class="d-flex justify-content-between mb-2 small text-muted">
                                                    <span>ค่าอาหาร</span>
                                                    <span>฿{{ number_format($order->subtotal, 2) }}</span>
                                                </div>

                                                @if ($order->delivery_fee > 0)
                                                    <div class="d-flex justify-content-between mb-2 small text-muted">
                                                        <span>ค่าจัดส่ง</span>
                                                        <span>฿{{ number_format($order->delivery_fee, 2) }}</span>
                                                    </div>
                                                @endif

                                                <div
                                                    class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                                                    <span class="fw-bold text-dark">ยอดสุทธิ</span>
                                                    <span
                                                        class="fs-4 fw-bolder text-primary">฿{{ number_format($order->total, 2) }}</span>
                                                </div>
                                            </div>

                                            <div class="d-grid gap-2 mt-4">
                                                <a href="{{ route('orders.show', $order->id) }}"
                                                    class="btn btn-outline-primary rounded-pill">
                                                    <i class="fas fa-eye me-2"></i>รายละเอียด
                                                </a>

                                                @if ($order->payment && $order->payment->payment_status != 'paid' && $order->status != 'cancelled')
                                                    <a href="{{ route('payments.show', $order->id) }}"
                                                        class="btn btn-primary rounded-pill shadow-sm">
                                                        <i class="fas fa-credit-card me-2"></i>ชำระเงินทันที
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="d-flex justify-content-center mt-5" data-aos="fade-up">
                        {{ $orders->links() }}
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-5" data-aos="zoom-in">
                <div class="empty-state-icon">
                    <i class="fas fa-shopping-basket"></i>
                </div>
                <h3 class="fw-bold mb-3">ยังไม่มีรายการคำสั่งซื้อ</h3>
                <p class="text-muted mb-4">คุณยังไม่เคยสั่งอาหารกับเรา<br>ลองเลือกเมนูอร่อยๆ สักจานไหมครับ?</p>
                <a href="{{ route('menu.index') }}" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm hover-scale">
                    <i class="fas fa-utensils me-2"></i>ดูเมนูอาหาร
                </a>
            </div>
        @endif
    </div>
@endsection
