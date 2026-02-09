@extends('layouts.app')

@section('title', 'จัดการ QR Code - Admin')

@section('styles')
    <style>
        .admin-header {
            background: linear-gradient(135deg, #1a237e 0%, #0d47a1 100%);
            padding: 3rem 0;
            color: white;
        }

        .qr-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            height: 100%;
            /* ให้การ์ดสูงเท่ากัน */
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .qr-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        /* กรอบใส่ QR Code */
        .qr-code-container {
            margin: 1rem auto;
            padding: 1rem;
            background: white;
            display: inline-block;
        }

        .table-badge {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
            margin-top: 1.5rem;
        }
    </style>
@endsection

@section('content')
    <div class="admin-header">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3" data-aos="fade-up">
                <i class="fas fa-qrcode me-3"></i>จัดการ QR Code
            </h1>
            <p class="lead mb-0" data-aos="fade-up" data-aos-delay="100">
                สร้างและจัดการ QR Code สำหรับโต๊ะทั้งหมด
            </p>
        </div>
    </div>

    <div class="container my-5">
        <div class="text-end mb-4" data-aos="fade-left">
            <a href="{{ route('admin.qrcodes.print') }}" class="btn btn-primary btn-lg" target="_blank">
                <i class="fas fa-print me-2"></i>พิมพ์ QR Code ทั้งหมด
            </a>
        </div>

        <div class="row g-4">
            @foreach ($tables as $index => $table)
                <div class="col-md-6 col-lg-4 col-xl-3" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                    <div class="qr-card">
                        <div>
                            <div class="table-badge">
                                <i class="fas fa-chair me-2"></i>{{ $table->table_number }}
                            </div>

                            <div class="qr-code-container">
                                {!! QrCode::size(150)->generate(url('/qr/' . $table->qr_code)) !!}
                            </div>

                            <p class="text-muted mb-2">
                                <i class="fas fa-user me-1"></i>{{ $table->seats }} ที่นั่ง
                            </p>

                            <p class="mb-3">
                                <span
                                    class="badge bg-{{ $table->status == 'available' ? 'success' : ($table->status == 'occupied' ? 'danger' : 'warning') }}">
                                    {{ $table->status == 'available' ? 'ว่าง' : ($table->status == 'occupied' ? 'ไม่ว่าง' : 'จองแล้ว') }}
                                </span>
                            </p>

                            <div class="mt-2">
                                <small class="text-muted">
                                    Code: {{ $table->qr_code ?? 'QR-' . $table->table_number }}
                                </small>
                            </div>
                        </div>

                        <div class="action-buttons">
                            <a href="{{ route('admin.qrcodes.download', $table->id) }}" class="btn btn-success btn-sm">
                                <i class="fas fa-download me-1"></i>ดาวน์โหลด
                            </a>
                            <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal"
                                data-bs-target="#modal-preview-{{ $table->id }}">
                                <i class="fas fa-eye me-1"></i>ดูตัวอย่าง
                            </button>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="modal-preview-{{ $table->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="fas fa-qrcode me-2"></i>QR Code โต๊ะ {{ $table->table_number }}
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-center bg-light">
                                <div class="p-4 bg-white d-inline-block rounded shadow-sm my-3">
                                    {!! QrCode::size(300)->generate(url('/qr/' . $table->qr_code)) !!}
                                </div>
                                <p class="h5 mt-2">สแกนเพื่อสั่งอาหาร</p>
                                <!-- <p class="text-muted">{{ url('/qr/QR-TABLE-00' . $table->id) }}</p> -->
                                <p class="text-muted">{{ url('/qr/' . $table->qr_code) }}</p>
                            </div>
                            <div class="modal-footer">
                                <a href="{{ route('admin.qrcodes.download', $table->id) }}" class="btn btn-primary">
                                    <i class="fas fa-download me-1"></i>ดาวน์โหลดรูปภาพ
                                </a>
                                <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">ปิดหน้าต่าง</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="alert alert-info mt-5 shadow-sm" data-aos="fade-up">
            <h5 class="fw-bold mb-3">
                <i class="fas fa-info-circle me-2"></i>วิธีใช้งาน QR Code
            </h5>
            <ol class="mb-0">
                <li>คลิก <strong>"ดูตัวอย่าง"</strong> เพื่อทดสอบสแกนหน้าจอ</li>
                <li>คลิก <strong>"ดาวน์โหลด"</strong> เพื่อบันทึกไฟล์ไปพิมพ์</li>
                <li>นำ QR Code ไปวางบนโต๊ะเพื่อให้ลูกค้าสแกนสั่งอาหาร</li>
                <li>ระบบจะระบุหมายเลขโต๊ะอัตโนมัติเมื่อลูกค้าสแกน</li>
            </ol>
        </div>
    </div>
@endsection

@section('scripts')
@endsection
