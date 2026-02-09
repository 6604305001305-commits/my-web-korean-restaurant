@extends('layouts.app')

@section('title', 'คำสั่งซื้อของฉัน - Korean Restaurant')

@section('styles')
    <style>
        .orders-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            padding: 3rem 0;
            color: white;
        }

        .order-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }

        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .order-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 1.5rem;
            border-bottom: 3px solid var(--primary-color);
        }

        .order-body {
            padding: 1.5rem;
        }

        .order-number {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .status-badge {
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .order-item-row {
            padding: 1rem;
            border-bottom: 1px solid #e0e0e0;
        }

        .order-item-row:last-child {
            border-bottom: none;
        }

        .order-total {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            padding: 1.5rem;
            border-radius: 15px;
            margin-top: 1rem;
        }

        .timeline {
            position: relative;
            padding-left: 2rem;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 8px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e0e0e0;
        }

        .timeline-item {
            position: relative;
            padding-bottom: 1rem;
        }

        .timeline-dot {
            position: absolute;
            left: -1.5rem;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: white;
            border: 3px solid #e0e0e0;
        }

        .timeline-dot.active {
            border-color: var(--primary-color);
            background: var(--primary-color);
        }
    </style>
@endsection

@section('content')
    <!-- Header -->
    <div class="orders-header">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3" data-aos="fade-up">
                <i class="fas fa-shopping-bag me-3"></i>คำสั่งซื้อของฉัน
            </h1>
            <p class="lead mb-0" data-aos="fade-up" data-aos-delay="100">
                ดูประวัติและสถานะการสั่งซื้อทั้งหมด
            </p>
        </div>
    </div>

    <div class="container my-5">
        @if ($orders->count() > 0)
            @foreach ($orders as $index => $order)
                <div class="order-card" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                    <!-- Order Header -->
                    <div class="order-header">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <div class="order-number mb-2">
                                    <i class="fas fa-receipt me-2"></i>{{ $order->order_number }}
                                </div>
                                <small class="text-muted">
                                    <i class="fas fa-calendar me-1"></i>{{ $order->created_at->format('d/m/Y H:i') }}
                                </small>
                            </div>
                            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                                @if ($order->status == 'pending')
                                    <span class="status-badge bg-warning text-dark">
                                        <i class="fas fa-clock me-1"></i>รอดำเนินการ
                                    </span>
                                @elseif($order->status == 'confirmed')
                                    <span class="status-badge bg-info text-white">
                                        <i class="fas fa-check-circle me-1"></i>ยืนยันแล้ว
                                    </span>
                                @elseif($order->status == 'preparing')
                                    <span class="status-badge bg-primary text-white">
                                        <i class="fas fa-utensils me-1"></i>กำลังเตรียม
                                    </span>
                                @elseif($order->status == 'ready')
                                    <span class="status-badge bg-success text-white">
                                        <i class="fas fa-check-double me-1"></i>พร้อมเสิร์ฟ
                                    </span>
                                @elseif($order->status == 'completed')
                                    <span class="status-badge bg-secondary text-white">
                                        <i class="fas fa-flag-checkered me-1"></i>เสร็จสิ้น
                                    </span>
                                @else
                                    <span class="status-badge bg-danger text-white">
                                        <i class="fas fa-times-circle me-1"></i>ยกเลิก
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Order Body -->
                    <div class="order-body">
                        <div class="row">
                            <!-- Order Items -->
                            <div class="col-lg-7">
                                <h5 class="fw-bold mb-3">
                                    <i class="fas fa-list me-2 text-primary"></i>รายการอาหาร
                                </h5>

                                @foreach ($order->orderItems->take(3) as $item)
                                    <div class="order-item-row">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>{{ $item->menuItem->name }}</strong>
                                                <small class="d-block text-muted">x{{ $item->quantity }}</small>
                                                @if ($item->special_instructions)
                                                    <small class="d-block text-muted">
                                                        <i
                                                            class="fas fa-comment-dots me-1"></i>{{ $item->special_instructions }}
                                                    </small>
                                                @endif
                                            </div>
                                            <div class="text-end">
                                                <strong
                                                    class="text-primary">฿{{ number_format($item->subtotal, 2) }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                @if ($order->orderItems->count() > 3)
                                    <div class="text-center mt-3">
                                        <a href="{{ route('orders.show', $order->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            ดูทั้งหมด {{ $order->orderItems->count() }} รายการ
                                        </a>
                                    </div>
                                @endif
                            </div>

                            <!-- Order Info -->
                            <div class="col-lg-5 mt-4 mt-lg-0">
                                <h5 class="fw-bold mb-3">
                                    <i class="fas fa-info-circle me-2 text-primary"></i>ข้อมูลการสั่งซื้อ
                                </h5>

                                <div class="mb-3">
                                    <small class="text-muted d-block mb-1">ประเภท:</small>
                                    @if ($order->order_type == 'online')
                                        <span class="badge bg-info">
                                            <i class="fas fa-motorcycle me-1"></i>สั่งกลับบ้าน
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            <i class="fas fa-utensils me-1"></i>Dine-in
                                            @if ($order->table)
                                                (โต๊ะ {{ $order->table->table_number }})
                                            @endif
                                        </span>
                                    @endif
                                </div>

                                @if ($order->payment)
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1">การชำระเงิน:</small>
                                        @if ($order->payment->payment_status == 'paid')
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i>ชำระเงินแล้ว
                                            </span>
                                        @else
                                            <span class="badge bg-warning text-dark">
                                                <i class="fas fa-clock me-1"></i>รอชำระเงิน
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                <div class="order-total">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>ราคารวม:</span>
                                        <strong>฿{{ number_format($order->subtotal, 2) }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>ภาษี VAT 7%:</span>
                                        <strong>฿{{ number_format($order->tax, 2) }}</strong>
                                    </div>
                                    @if ($order->delivery_fee > 0)
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>ค่าจัดส่ง:</span>
                                            <strong>฿{{ number_format($order->delivery_fee, 2) }}</strong>
                                        </div>
                                    @endif
                                    <hr>
                                    <div class="d-flex justify-content-between">
                                        <strong>ยอดรวมทั้งสิ้น:</strong>
                                        <strong class="text-primary" style="font-size: 1.3rem;">
                                            ฿{{ number_format($order->total, 2) }}
                                        </strong>
                                    </div>
                                </div>

                                <div class="d-grid gap-2 mt-3">
                                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-primary">
                                        <i class="fas fa-eye me-2"></i>ดูรายละเอียด
                                    </a>
                                    @if ($order->payment && $order->payment->payment_status != 'paid')
                                        <a href="{{ route('payments.show', $order->id) }}" class="btn btn-success">
                                            <i class="fas fa-credit-card me-2"></i>ชำระเงิน
                                        </a>
                                    @endif
                                    <a href="{{ route('payments.receipt', $order->id) }}" class="btn btn-outline-secondary"
                                        target="_blank">
                                        <i class="fas fa-receipt me-2"></i>ใบเสร็จ
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Pagination -->
            <div class="mt-4" data-aos="fade-up">
                {{ $orders->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-5" data-aos="zoom-in">
                <i class="fas fa-shopping-bag" style="font-size: 8rem; color: #e0e0e0; margin-bottom: 2rem;"></i>
                <h3 class="fw-bold mb-3">ยังไม่มีคำสั่งซื้อ</h3>
                <p class="text-muted mb-4">คุณยังไม่เคยสั่งอาหารกับเรา<br>มาเลือกเมนูอร่อยๆ กันเถอะ!</p>
                <a href="{{ route('menu.index') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-utensils me-2"></i>เลือกเมนูอาหาร
                </a>
            </div>
        @endif
    </div>
@endsection
