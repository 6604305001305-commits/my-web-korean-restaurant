@extends('layouts.admin')

@section('title', 'จัดการคำสั่งซื้อ - Admin Panel')

@section('styles')
    <style>
        .card-custom {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: none;
            overflow: hidden;
        }

        .filter-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 0, 0, 0.02);
        }

        /* Form Controls */
        .form-control,
        .form-select {
            border-radius: 10px;
            border: 1px solid #eee;
            padding: 0.6rem 1rem;
            font-size: 0.95rem;
        }

        .form-control:focus,
        .form-select:focus {
            box-shadow: 0 0 0 3px rgba(198, 40, 40, 0.1);
            border-color: var(--primary-color);
        }

        .form-label {
            font-weight: 600;
            color: #555;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        /* Table Styling */
        .table thead th {
            border-bottom: 2px solid #f0f0f0;
            color: #888;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            padding: 1rem;
        }

        .table tbody td {
            vertical-align: middle;
            padding: 1rem;
            border-bottom: 1px solid #f9f9f9;
            color: #444;
        }

        .table-hover tbody tr:hover {
            background-color: #fafafa;
        }

        /* Status Select Badge Style */
        .status-select {
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 0.3rem 2rem 0.3rem 1rem;
            border: none;
            cursor: pointer;
            width: auto;
            display: inline-block;
        }

        /* Soft Badges */
        .badge-soft-success {
            background-color: #e8f5e9;
            color: #2ecc71;
        }

        .badge-soft-warning {
            background-color: #fff8e1;
            color: #ffc107;
        }

        .badge-soft-info {
            background-color: #e1f5fe;
            color: #03a9f4;
        }

        .badge-soft-danger {
            background-color: #ffebee;
            color: #ef5350;
        }

        .badge-soft-primary {
            background-color: #e3f2fd;
            color: #2196f3;
        }

        .badge-soft-secondary {
            background-color: #f5f5f5;
            color: #9e9e9e;
        }

        .pagination {
            justify-content: center;
            margin-top: 2rem;
        }

        .btn-action {
            width: 32px;
            height: 32px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: 0.2s;
        }

        .btn-action:hover {
            transform: translateY(-2px);
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-1">จัดการคำสั่งซื้อ</h2>
                <p class="text-muted mb-0">รายการคำสั่งซื้อทั้งหมดในระบบ</p>
            </div>
            <div>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-light text-muted border-0 shadow-sm">
                    <i class="fas fa-sync-alt me-1"></i> รีเฟรช
                </a>
            </div>
        </div>

        <div class="filter-card mb-4" data-aos="fade-up">
            <form action="{{ route('admin.orders.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4 col-lg-3">
                        <label class="form-label">ค้นหา</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i
                                    class="fas fa-search"></i></span>
                            <input type="text" name="search" class="form-control border-start-0 ps-0"
                                placeholder="หมายเลข, ชื่อลูกค้า..." value="{{ request('search') }}">
                        </div>
                    </div>

                    <div class="col-md-3 col-lg-2">
                        <label class="form-label">สถานะ</label>
                        <select name="status" class="form-select">
                            <option value="">ทั้งหมด</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>รอดำเนินการ
                            </option>
                            <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>ยืนยันแล้ว
                            </option>
                            <option value="preparing" {{ request('status') == 'preparing' ? 'selected' : '' }}>กำลังเตรียม
                            </option>
                            <option value="ready" {{ request('status') == 'ready' ? 'selected' : '' }}>พร้อมเสิร์ฟ</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>เสร็จสิ้น
                            </option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>ยกเลิก
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3 col-lg-2">
                        <label class="form-label">ประเภท</label>
                        <select name="order_type" class="form-select">
                            <option value="">ทั้งหมด</option>
                            <option value="online" {{ request('order_type') == 'online' ? 'selected' : '' }}>Online</option>
                            <option value="dine_in" {{ request('order_type') == 'dine_in' ? 'selected' : '' }}>Dine-in
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100 fw-bold">
                            ค้นหา
                        </button>
                    </div>

                    <div class="col-md-1">
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary w-100"
                            title="ล้างค่า">
                            <i class="fas fa-undo"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <div class="card-custom" data-aos="fade-up" data-aos-delay="100">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Order ID</th>
                                <th>ลูกค้า</th>
                                <th>เบอร์โทร</th>
                                <th>ประเภท</th>
                                <th class="text-center">โต๊ะ</th>
                                <th>ยอดรวม</th>
                                <th>สถานะ</th>
                                <th>วันที่สั่ง</th>
                                <th>ชำระเงิน</th>
                                <th class="text-end pe-4">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td class="ps-4">
                                        <span class="fw-bold text-primary">#{{ $order->order_number }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded-circle p-2 me-2 d-flex align-items-center justify-content-center"
                                                style="width: 32px; height: 32px;">
                                                <i class="fas fa-user text-secondary small"></i>
                                            </div>
                                            <span class="fw-medium">{{ $order->customer_name }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $order->customer_phone ?? '-' }}</td>
                                    <td>
                                        @if ($order->order_type == 'online')
                                            <span
                                                class="badge badge-soft-info border border-info border-opacity-25 rounded-pill px-3">Online</span>
                                        @else
                                            <span
                                                class="badge badge-soft-success border border-success border-opacity-25 rounded-pill px-3">Dine-in</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($order->table)
                                            <span
                                                class="fw-bold text-dark bg-light px-2 py-1 rounded">{{ $order->table->table_number }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td><strong class="text-dark">฿{{ number_format($order->total, 2) }}</strong></td>
                                    <td>
                                        <select
                                            class="form-select form-select-sm status-select
                                            @if ($order->status == 'pending') bg-warning text-dark
                                            @elseif($order->status == 'confirmed') bg-info text-white
                                            @elseif($order->status == 'preparing') bg-primary text-white
                                            @elseif($order->status == 'ready') bg-success text-white
                                            @elseif($order->status == 'completed') bg-secondary text-white
                                            @else bg-danger text-white @endif"
                                            onchange="updateStatus({{ $order->id }}, this.value)">
                                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>
                                                รอดำเนินการ</option>
                                            <option value="confirmed"
                                                {{ $order->status == 'confirmed' ? 'selected' : '' }}>ยืนยันแล้ว</option>
                                            <option value="preparing"
                                                {{ $order->status == 'preparing' ? 'selected' : '' }}>กำลังเตรียม</option>
                                            <option value="ready" {{ $order->status == 'ready' ? 'selected' : '' }}>
                                                พร้อมเสิร์ฟ</option>
                                            <option value="completed"
                                                {{ $order->status == 'completed' ? 'selected' : '' }}>เสร็จสิ้น</option>
                                            <option value="cancelled"
                                                {{ $order->status == 'cancelled' ? 'selected' : '' }}>ยกเลิก</option>
                                        </select>
                                    </td>
                                    <td class="text-muted small">
                                        <div><i class="far fa-calendar me-1"></i>{{ $order->created_at->format('d/m/Y') }}
                                        </div>
                                        <div><i class="far fa-clock me-1"></i>{{ $order->created_at->format('H:i') }}</div>
                                    </td>
                                    <td>
                                        @if ($order->payment && $order->payment->payment_status == 'paid')
                                            <span class="badge bg-success bg-opacity-10 text-success"><i
                                                    class="fas fa-check me-1"></i>ชำระแล้ว</span>
                                        @else
                                            <span class="badge bg-warning bg-opacity-10 text-warning text-dark"><i
                                                    class="fas fa-clock me-1"></i>รอชำระ</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="{{ route('admin.orders.show', $order->id) }}"
                                            class="btn-action btn-outline-primary bg-white border border-primary text-primary"
                                            title="ดูรายละเอียด">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center py-5">
                                        <div class="d-flex flex-column align-items-center">
                                            <div class="bg-light rounded-circle p-4 mb-3">
                                                <i class="fas fa-clipboard-list fa-3x text-muted"></i>
                                            </div>
                                            <h5 class="text-muted fw-bold">ไม่พบข้อมูลคำสั่งซื้อ</h5>
                                            <p class="text-muted small mb-0">ลองเปลี่ยนเงื่อนไขการค้นหา หรือรอคำสั่งซื้อใหม่
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer bg-white border-top-0 py-3">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function updateStatus(orderId, status) {
            // ใช้ SweetAlert ถ้ามี หรือใช้ confirm ปกติ
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'ยืนยันการเปลี่ยนสถานะ?',
                    text: "คุณต้องการเปลี่ยนสถานะคำสั่งซื้อใช่หรือไม่",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#c62828',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'ใช่, เปลี่ยนเลย',
                    cancelButtonText: 'ยกเลิก'
                }).then((result) => {
                    if (result.isConfirmed) {
                        performStatusUpdate(orderId, status);
                    } else {
                        location.reload(); // Revert selection
                    }
                });
            } else {
                if (confirm('ยืนยันการเปลี่ยนสถานะ?')) {
                    performStatusUpdate(orderId, status);
                } else {
                    location.reload();
                }
            }
        }

        function performStatusUpdate(orderId, status) {
            $.ajax({
                url: '/admin/orders/' + orderId + '/status',
                method: 'POST',
                data: {
                    status: status,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'สำเร็จ',
                            text: 'อัปเดตสถานะเรียบร้อยแล้ว',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => location.reload());
                    } else {
                        location.reload();
                    }
                },
                error: function() {
                    alert('เกิดข้อผิดพลาดในการอัปเดต');
                }
            });
        }
    </script>
@endsection
