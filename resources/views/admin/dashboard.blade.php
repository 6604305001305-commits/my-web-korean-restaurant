@extends('layouts.admin')

@section('title', 'Dashboard - Admin Panel')

@section('styles')
    <style>
        /* Stats Card Design */
        .stats-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.02);
            position: relative;
            overflow: hidden;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        /* Card Custom for Tables/Lists */
        .card-custom {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: none;
            overflow: hidden;
        }

        .card-custom .card-header {
            background: white;
            border-bottom: 1px solid #f0f0f0;
            padding: 1.5rem;
        }

        .card-custom .card-body {
            padding: 1.5rem;
        }

        /* Table Styling */
        .table thead th {
            border-top: none;
            border-bottom: 2px solid #f0f0f0;
            color: #888;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table tbody td {
            vertical-align: middle;
            padding: 1rem 0.75rem;
            border-bottom: 1px solid #f9f9f9;
        }

        .table-hover tbody tr:hover {
            background-color: #fafafa;
        }

        /* Status Badge */
        .badge-status {
            padding: 0.5em 1em;
            border-radius: 30px;
            font-weight: 500;
            font-size: 0.8rem;
        }

        /* Soft Badge Colors */
        .bg-soft-warning {
            background-color: #fff8e1;
            color: #ffc107;
        }

        .bg-soft-info {
            background-color: #e1f5fe;
            color: #03a9f4;
        }

        .bg-soft-success {
            background-color: #e8f5e9;
            color: #2ecc71;
        }

        .bg-soft-danger {
            background-color: #ffebee;
            color: #ef5350;
        }

        .bg-soft-primary {
            background-color: #e3f2fd;
            color: #2196f3;
        }

        .bg-soft-secondary {
            background-color: #f5f5f5;
            color: #9e9e9e;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold text-dark mb-1">Dashboard Overview</h2>
                <p class="text-muted mb-0">ยินดีต้อนรับกลับ, ผู้ดูแลระบบ 👋</p>
            </div>
            <div>
                <div class="d-inline-flex align-items-center bg-white px-3 py-2 rounded-pill shadow-sm">
                    <span class="badge bg-success rounded-circle p-1 me-2"><span class="visually-hidden">Online</span></span>
                    <span class="text-muted small fw-bold">System Online</span>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-6 col-xl-3" data-aos="fade-up" data-aos-delay="0">
                <div class="stats-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small text-uppercase fw-bold mb-1">คำสั่งซื้อวันนี้</p>
                            <h2 class="fw-bold mb-0 text-dark">{{ $stats['today_orders'] }}</h2>
                            <div class="mt-2">
                                <span class="badge bg-soft-warning">
                                    <i class="fas fa-clock me-1"></i>รอ {{ $stats['pending_orders'] }}
                                </span>
                            </div>
                        </div>
                        <div class="stats-icon text-white"
                            style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3" data-aos="fade-up" data-aos-delay="100">
                <div class="stats-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small text-uppercase fw-bold mb-1">ยอดขายวันนี้</p>
                            <h2 class="fw-bold mb-0 text-dark">฿{{ number_format($stats['today_revenue'], 0) }}</h2>
                            <div class="mt-2">
                                <small class="text-muted" style="font-size: 0.8rem;">รวมทั้งสิ้น
                                    ฿{{ number_format($stats['total_revenue'], 0) }}</small>
                            </div>
                        </div>
                        <div class="stats-icon text-white"
                            style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3" data-aos="fade-up" data-aos-delay="200">
                <div class="stats-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small text-uppercase fw-bold mb-1">โต๊ะว่าง</p>
                            <h2 class="fw-bold mb-0 text-dark">{{ $stats['available_tables'] }}</h2>
                            <div class="mt-2">
                                <span class="text-success small"><i class="fas fa-check-circle me-1"></i>พร้อมบริการ</span>
                            </div>
                        </div>
                        <div class="stats-icon text-white"
                            style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                            <i class="fas fa-chair"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3" data-aos="fade-up" data-aos-delay="300">
                <div class="stats-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small text-uppercase fw-bold mb-1">เมนูทั้งหมด</p>
                            <h2 class="fw-bold mb-0 text-dark">{{ $stats['total_menu_items'] }}</h2>
                            <div class="mt-2">
                                <small class="text-muted">ลูกค้า {{ $stats['total_customers'] }} คน</small>
                            </div>
                        </div>
                        <div class="stats-icon text-white"
                            style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                            <i class="fas fa-utensils"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8" data-aos="fade-up" data-aos-delay="400">
                <div class="card-custom h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0 text-dark">คำสั่งซื้อล่าสุด</h5>
                        <a href="{{ route('admin.orders.index') }}"
                            class="btn btn-sm btn-light text-primary fw-bold rounded-pill px-3">ดูทั้งหมด</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">Order ID</th>
                                        <th>ลูกค้า</th>
                                        <th>ประเภท</th>
                                        <th>ยอดรวม</th>
                                        <th>สถานะ</th>
                                        <th>เวลา</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recentOrders as $order)
                                        <tr>
                                            <td class="ps-4 fw-bold text-primary">#{{ $order->order_number }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light rounded-circle p-2 me-2 d-flex align-items-center justify-content-center"
                                                        style="width: 35px; height: 35px;">
                                                        <i class="fas fa-user text-secondary small"></i>
                                                    </div>
                                                    <span class="fw-medium">{{ $order->customer_name }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                @if ($order->order_type == 'online')
                                                    <span
                                                        class="badge bg-soft-info border border-info border-opacity-25 rounded-pill px-3">Online</span>
                                                @else
                                                    <span
                                                        class="badge bg-soft-success border border-success border-opacity-25 rounded-pill px-3">Dine-in</span>
                                                @endif
                                            </td>
                                            <td class="fw-bold">฿{{ number_format($order->total, 2) }}</td>
                                            <td>
                                                @if ($order->status == 'pending')
                                                    <span class="badge bg-soft-warning">รอดำเนินการ</span>
                                                @elseif($order->status == 'confirmed')
                                                    <span class="badge bg-soft-info">ยืนยันแล้ว</span>
                                                @elseif($order->status == 'preparing')
                                                    <span class="badge bg-soft-primary">กำลังเตรียม</span>
                                                @elseif($order->status == 'ready')
                                                    <span class="badge bg-soft-success">พร้อมเสิร์ฟ</span>
                                                @elseif($order->status == 'completed')
                                                    <span class="badge bg-soft-secondary">เสร็จสิ้น</span>
                                                @else
                                                    <span class="badge bg-soft-danger">ยกเลิก</span>
                                                @endif
                                            </td>
                                            <td class="text-muted small">{{ $order->created_at->diffForHumans() }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card-custom mb-4" data-aos="fade-up" data-aos-delay="500">
                    <div class="card-header">
                        <h5 class="fw-bold mb-0 text-dark">เมนูยอดนิยม 🔥</h5>
                    </div>
                    <div class="card-body">
                        @foreach ($popularItems as $item)
                            <div
                                class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom border-light last-no-border">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        @if ($item->image)
                                            <img src="{{ asset('storage/' . $item->image) }}" class="rounded-3 shadow-sm"
                                                style="width: 50px; height: 50px; object-fit: cover;"
                                                alt="{{ $item->name }}">
                                        @else
                                            <div class="rounded-3 bg-light d-flex align-items-center justify-content-center shadow-sm"
                                                style="width: 50px; height: 50px;">
                                                <i class="fas fa-utensils text-muted"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold text-dark">{{ Str::limit($item->name, 20) }}</h6>
                                        <small class="text-muted">฿{{ number_format($item->price, 0) }}</small>
                                    </div>
                                </div>
                                <span class="badge bg-primary rounded-pill">{{ $item->order_items_count }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="card-custom" data-aos="fade-up" data-aos-delay="600">
                    <div class="card-header">
                        <h5 class="fw-bold mb-0 text-dark">สถานะคำสั่งซื้อ</h5>
                    </div>
                    <div class="card-body">
                        @foreach ($ordersByStatus as $status => $count)
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="d-flex align-items-center">
                                    @if ($status == 'pending')
                                        <span class="badge bg-warning p-2 rounded-circle me-2"> </span>
                                        <span class="text-dark">รอดำเนินการ</span>
                                    @elseif($status == 'preparing')
                                        <span class="badge bg-primary p-2 rounded-circle me-2"> </span>
                                        <span class="text-dark">กำลังเตรียม</span>
                                    @elseif($status == 'completed')
                                        <span class="badge bg-success p-2 rounded-circle me-2"> </span>
                                        <span class="text-dark">เสร็จสิ้น</span>
                                    @else
                                        <span class="badge bg-secondary p-2 rounded-circle me-2"> </span>
                                        <span class="text-capitalize text-dark">{{ $status }}</span>
                                    @endif
                                </div>
                                <span class="fw-bold text-dark">{{ $count }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
