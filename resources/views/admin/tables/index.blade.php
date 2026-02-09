@extends('layouts.admin')

@section('title', 'จัดการโต๊ะ - Admin Panel')

@section('styles')
    <style>
        .table-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            overflow: hidden;
            height: 100%;
            position: relative;
        }

        .table-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        /* แถบสีสถานะด้านบน */
        .status-bar {
            height: 6px;
            width: 100%;
            position: absolute;
            top: 0;
            left: 0;
        }

        .status-available {
            background-color: #2ecc71;
        }

        /* เขียว */
        .status-occupied {
            background-color: #e74c3c;
        }

        /* แดง */
        .status-reserved {
            background-color: #f1c40f;
        }

        /* เหลือง */

        .table-icon-wrapper {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2.5rem;
            transition: 0.3s;
        }

        /* สีพื้นหลังไอคอนแบบจางๆ */
        .bg-soft-success {
            background-color: #e8f5e9;
            color: #2ecc71;
        }

        .bg-soft-danger {
            background-color: #ffebee;
            color: #e74c3c;
        }

        .bg-soft-warning {
            background-color: #fff8e1;
            color: #f1c40f;
        }

        .table-number {
            font-size: 1.8rem;
            font-weight: 800;
            color: #2d3436;
            margin-bottom: 0.5rem;
        }

        .card-footer-custom {
            background-color: #f8f9fa;
            padding: 1rem;
            border-top: 1px solid #eee;
        }

        .status-select {
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 600;
            padding: 0.5rem;
            cursor: pointer;
            text-align: center;
        }

        .status-select:focus {
            box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.05);
            border-color: var(--primary-color);
        }

        /* Legend (คำอธิบายสี) */
        .legend-container {
            background: white;
            border-radius: 50px;
            padding: 0.5rem 1.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: inline-flex;
            gap: 20px;
            margin-bottom: 2rem;
        }

        .legend-item {
            display: flex;
            align-items: center;
            font-size: 0.9rem;
            font-weight: 600;
            color: #636e72;
        }

        .legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 8px;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-1">จัดการโต๊ะอาหาร</h2>
                <p class="text-muted mb-0">สถานะโต๊ะทั้งหมดในร้าน</p>
            </div>
            <a href="{{ route('admin.qrcodes.index') }}" class="btn btn-outline-primary px-4 py-2 rounded-pill fw-bold">
                <i class="fas fa-qrcode me-2"></i>จัดการ QR Code
            </a>
        </div>

        <div class="d-flex justify-content-center">
            <div class="legend-container">
                <div class="legend-item">
                    <div class="legend-dot status-available"></div>ว่าง
                </div>
                <div class="legend-item">
                    <div class="legend-dot status-occupied"></div>ไม่ว่าง
                </div>
                <div class="legend-item">
                    <div class="legend-dot status-reserved"></div>จองแล้ว
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            @foreach ($tables as $table)
                <div class="col-md-6 col-lg-4 col-xl-3" data-aos="fade-up">
                    <div class="table-card">
                        <div
                            class="status-bar
                            @if ($table->status == 'available') status-available
                            @elseif($table->status == 'occupied') status-occupied
                            @else status-reserved @endif">
                        </div>

                        <div class="card-body text-center pt-4 pb-0">
                            <div
                                class="table-icon-wrapper
                                @if ($table->status == 'available') bg-soft-success
                                @elseif($table->status == 'occupied') bg-soft-danger
                                @else bg-soft-warning @endif">
                                <i class="fas fa-chair"></i>
                            </div>

                            <div class="mb-4">
                                <span class="text-muted text-uppercase small fw-bold" style="letter-spacing: 1px;">Table
                                    No.</span>
                                <h3 class="table-number">{{ $table->table_number }}</h3>
                                <div class="badge bg-light text-secondary rounded-pill px-3 py-2 mt-1 border">
                                    <i class="fas fa-users me-1"></i> {{ $table->seats }} ที่นั่ง
                                </div>
                            </div>
                        </div>

                        <div class="card-footer-custom">
                            <div class="d-flex gap-2">
                                <select
                                    class="form-select status-select w-100
                                    @if ($table->status == 'available') text-success border-success
                                    @elseif($table->status == 'occupied') text-danger border-danger
                                    @else text-warning border-warning @endif"
                                    onchange="updateTableStatus({{ $table->id }}, this.value)">
                                    <option value="available" {{ $table->status == 'available' ? 'selected' : '' }}>🟢 ว่าง
                                    </option>
                                    <option value="occupied" {{ $table->status == 'occupied' ? 'selected' : '' }}>🔴 ไม่ว่าง
                                    </option>
                                    <option value="reserved" {{ $table->status == 'reserved' ? 'selected' : '' }}>🟡 จองแล้ว
                                    </option>
                                </select>
                            </div>
                            <div class="text-center mt-2">
                                <small class="text-muted" style="font-size: 0.7rem;">Code: {{ $table->qr_code }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center">
            {{ $tables->links() }}
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function updateTableStatus(tableId, status) {
            // ใช้ SweetAlert Confirm ก่อนเปลี่ยนสถานะ
            Swal.fire({
                title: 'เปลี่ยนสถานะโต๊ะ?',
                text: "คุณต้องการเปลี่ยนสถานะโต๊ะนี้ใช่หรือไม่",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'ใช่, เปลี่ยนเลย',
                cancelButtonText: 'ยกเลิก'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/admin/tables/' + tableId +
                        '/status', // ตรวจสอบ Route ใน web.php ด้วยว่ามีไหม
                        method: 'POST',
                        data: {
                            status: status,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            const Toast = Swal.mixin({
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 1500,
                                timerProgressBar: false
                            });
                            Toast.fire({
                                icon: 'success',
                                title: 'อัปเดตสถานะเรียบร้อย'
                            }).then(() => location.reload());
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'เกิดข้อผิดพลาด',
                                text: 'ไม่สามารถอัปเดตสถานะได้'
                            }).then(() => location.reload()); // รีเฟรชกลับเป็นค่าเดิม
                        }
                    });
                } else {
                    location.reload(); // ถ้ากดยกเลิก ให้รีเฟรชกลับเป็นค่าเดิม
                }
            });
        }
    </script>
@endsection
