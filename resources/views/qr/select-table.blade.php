@extends('layouts.app')

@section('title', 'เลือกโต๊ะ - Korean Restaurant')

@section('styles')
    <style>
        .table-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            padding: 4rem 0;
            color: white;
        }

        .table-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 3px solid transparent;
            position: relative;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .table-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        /* --- สถานะโต๊ะ (สำคัญ) --- */
        /* 1. ว่าง (Available) */
        .table-card.available {
            border-color: #28a745;
        }

        .table-card.available:hover {
            background-color: #f0fff4;
        }

        .table-card.available .table-icon {
            color: #28a745;
        }

        /* 2. ไม่ว่าง (Occupied) */
        .table-card.occupied {
            background: #fff5f5;
            border-color: #dc3545;
            cursor: not-allowed;
            opacity: 0.8;
        }

        .table-card.occupied .table-icon {
            color: #dc3545;
        }

        /* 3. จองแล้ว (Reserved) */
        .table-card.reserved {
            background: #fff9e6;
            border-color: #ffc107;
            cursor: not-allowed;
            opacity: 0.8;
        }

        .table-card.reserved .table-icon {
            color: #ffc107;
        }

        .table-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            transition: 0.3s;
        }

        .table-number {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .table-seats {
            color: #6c757d;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .status-badge {
            display: inline-block;
            padding: 0.5rem 1.2rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .status-available {
            background: #d4edda;
            color: #155724;
        }

        .status-occupied {
            background: #f8d7da;
            color: #721c24;
        }

        .status-reserved {
            background: #fff3cd;
            color: #856404;
        }

        .legend {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            display: inline-flex;
            gap: 20px;
            align-items: center;
        }

        .legend-item {
            display: flex;
            align-items: center;
        }

        .legend-icon {
            width: 15px;
            height: 15px;
            border-radius: 50%;
            margin-right: 8px;
        }

        .qr-scan-box {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            margin-bottom: 3rem;
            border: 1px solid #90caf9;
        }

        .qr-icon {
            font-size: 4rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
    </style>
@endsection

@section('content')
    <div class="table-header">
        <div class="container text-center">
            <h1 class="display-5 fw-bold mb-2" data-aos="fade-up">
                <i class="fas fa-chair me-2"></i>เลือกโต๊ะที่นั่ง
            </h1>
            <p class="lead mb-0 opacity-75" data-aos="fade-up" data-aos-delay="100">
                กรุณาเลือกโต๊ะที่ว่างเพื่อเริ่มสั่งอาหาร
            </p>
        </div>
    </div>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="qr-scan-box" data-aos="zoom-in">
                    <div class="d-flex align-items-center justify-content-center flex-column flex-md-row gap-4">
                        <div class="qr-icon mb-0">
                            <i class="fas fa-qrcode"></i>
                        </div>
                        <div class="text-md-start">
                            <h4 class="fw-bold mb-2 text-primary">สแกน QR Code ที่โต๊ะสะดวกกว่า!</h4>
                            <p class="text-muted mb-0">หากคุณนั่งอยู่ที่โต๊ะแล้ว สามารถใช้กล้องมือถือสแกน QR
                                Code<br>เพื่อเข้าสู่เมนูและสั่งอาหารได้ทันที โดยไม่ต้องเลือกโต๊ะเอง</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center" data-aos="fade-up">
            <div class="legend">
                <span class="fw-bold text-muted me-2 text-uppercase"
                    style="font-size: 0.8rem; letter-spacing: 1px;">Status:</span>
                <div class="legend-item">
                    <div class="legend-icon" style="background: #28a745;"></div>
                    <span class="fw-bold text-success">ว่าง</span>
                </div>
                <div class="legend-item">
                    <div class="legend-icon" style="background: #dc3545;"></div>
                    <span class="fw-bold text-danger">ไม่ว่าง</span>
                </div>
                <div class="legend-item">
                    <div class="legend-icon" style="background: #ffc107;"></div>
                    <span class="fw-bold text-warning">จองแล้ว</span>
                </div>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach ($tables as $index => $table)
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">

                    {{-- Form สำหรับเลือกโต๊ะ (เฉพาะโต๊ะว่าง) --}}
                    @if ($table->status == 'available')
                        <form action="{{ route('qr.select-table') }}" method="POST" class="table-form h-100">
                            @csrf
                            <input type="hidden" name="table_id" value="{{ $table->id }}">
                    @endif

                    <div class="table-card h-100 d-flex flex-column justify-content-between
                            {{ $table->status == 'available' ? 'available' : ($table->status == 'occupied' ? 'occupied' : 'reserved') }}"
                        onclick="@if ($table->status == 'available') this.closest('form').submit() @endif">

                        <div>
                            <div class="table-icon">
                                @if ($table->status == 'available')
                                    <i class="fas fa-chair"></i>
                                @elseif($table->status == 'occupied')
                                    <i class="fas fa-user-slash"></i>
                                @else
                                    <i class="fas fa-clock"></i>
                                @endif
                            </div>

                            <div class="table-number">
                                {{ $table->table_number }}
                            </div>

                            <div class="table-seats">
                                <i class="fas fa-user-friends me-1"></i> {{ $table->seats }} ที่นั่ง
                            </div>
                        </div>

                        <div class="mt-3">
                            @if ($table->status == 'available')
                                <span class="status-badge status-available shadow-sm">
                                    <i class="fas fa-check-circle me-1"></i>ว่าง
                                </span>
                                <div class="mt-2 text-success small fw-bold">
                                    <i class="fas fa-hand-pointer me-1"></i>คลิกเพื่อเลือก
                                </div>
                            @elseif($table->status == 'occupied')
                                <span class="status-badge status-occupied shadow-sm">
                                    <i class="fas fa-times-circle me-1"></i>ไม่ว่าง
                                </span>
                            @else
                                <span class="status-badge status-reserved shadow-sm">
                                    <i class="fas fa-bookmark me-1"></i>จองแล้ว
                                </span>
                            @endif
                        </div>
                    </div>

                    @if ($table->status == 'available')
                        </form>
                    @endif

                </div>
            @endforeach
        </div>

        <div class="text-center mt-5 mb-5" data-aos="fade-up">
            <p class="text-muted mb-3">ต้องการสั่งกลับบ้าน หรือดูเมนูก่อน?</p>
            <a href="{{ route('menu.index') }}" class="btn btn-primary btn-lg px-5 rounded-pill shadow-sm me-2">
                <i class="fas fa-utensils me-2"></i>ดูเมนูอาหาร
            </a>
            <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-lg px-5 rounded-pill">
                <i class="fas fa-home me-2"></i>กลับหน้าแรก
            </a>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // Loading animation เมื่อเลือกโต๊ะ
            $('.table-form').submit(function() {
                Swal.fire({
                    title: 'กำลังตรวจสอบ...',
                    html: 'กรุณารอสักครู่ ระบบกำลังพาท่านไปที่เมนู',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            });
        });
    </script>
@endsection
