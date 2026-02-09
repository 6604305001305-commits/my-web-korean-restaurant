@extends('layouts.app')

@section('title', 'ชำระเงิน - Korean Restaurant')

@section('styles')
    <style>
        .payment-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            padding: 3rem 0;
            color: white;
        }

        .payment-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        /* QR Code Styles */
        .qr-code-box {
            text-align: center;
            background: #f8f9fa;
            border-radius: 15px;
            padding: 2rem;
            border: 2px dashed #ddd;
            margin-bottom: 2rem;
        }

        .qr-code-box svg {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            background: white;
            padding: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        .upload-area {
            border: 3px dashed #ccc;
            border-radius: 15px;
            padding: 3rem;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            background: #f8f9fa;
        }

        .upload-area:hover {
            border-color: var(--primary-color);
            background: rgba(198, 40, 40, 0.05);
        }

        .upload-area.dragover {
            border-color: var(--primary-color);
            background: rgba(198, 40, 40, 0.1);
            transform: scale(1.02);
        }

        .upload-icon {
            font-size: 4rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .preview-image {
            max-width: 100%;
            max-height: 400px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
            margin: 1rem 0;
        }

        .order-info-box {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            border-radius: 15px;
            padding: 1.5rem;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 0.8rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.5);
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .bank-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 1rem;
        }

        .bank-logo {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #4caf50 0%, #45a049 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-right: 1rem;
        }

        .copy-btn {
            cursor: pointer;
            color: var(--primary-color);
            transition: all 0.3s ease;
        }

        .copy-btn:hover {
            transform: scale(1.2);
        }
    </style>
@endsection

@section('content')
    <div class="payment-header">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3" data-aos="fade-up">
                <i class="fas fa-credit-card me-3"></i>ชำระเงิน
            </h1>
            <p class="lead mb-0" data-aos="fade-up" data-aos-delay="100">
                สแกน QR Code หรือโอนเงินเพื่อชำระค่าอาหาร
            </p>
        </div>
    </div>

    <div class="container my-5">
        <div class="row">
            <div class="col-lg-8">
                <div class="payment-card" data-aos="fade-right">

                    @if (isset($promptpayQR))
                        <div class="qr-code-box">
                            <h4 class="fw-bold mb-3 text-primary">
                                <i class="fas fa-qrcode me-2"></i>สแกนเพื่อชำระเงิน
                            </h4>
                            <p class="text-muted mb-3">ยอดชำระ: <strong
                                    class="text-dark h5">฿{{ number_format($order->total, 2) }}</strong></p>

                            {{-- แสดงผล SVG QR Code (สำคัญ: ต้องใช้ {!! !!}) --}}
                            <div class="d-inline-block">
                                {!! $promptpayQR !!}
                            </div>

                            <p class="mt-3 text-muted small">PromptPay (พร้อมเพย์)</p>
                        </div>
                        <hr class="my-4">
                    @endif

                    <h3 class="fw-bold mb-4">
                        <i class="fas fa-upload me-2 text-primary"></i>อัพโหลดสลิปการโอนเงิน
                    </h3>

                    @if ($order->payment && $order->payment->payment_method == 'bank_transfer')
                        <div class="bank-card mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bank-logo">
                                    <i class="fas fa-university"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">ธนาคารกสิกรไทย</h5>
                                    <small class="text-muted">KASIKORN BANK</small>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <small class="text-muted d-block">ชื่อบัญชี</small>
                                    <strong>บริษัท Korean Restaurant จำกัด</strong>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <small class="text-muted d-block">เลขที่บัญชี</small>
                                    <div class="d-flex align-items-center">
                                        <strong class="me-2" id="accountNumber">123-4-56789-0</strong>
                                        <i class="fas fa-copy copy-btn" onclick="copyAccountNumber()" title="คัดลอก"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('payments.upload-slip', $order->id) }}" method="POST"
                        enctype="multipart/form-data" id="uploadForm">
                        @csrf

                        <div class="upload-area" id="uploadArea">
                            <div class="upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <h5 class="fw-bold mb-2">คลิกหรือลากไฟล์สลิปมาวางที่นี่</h5>
                            <p class="text-muted mb-3">รองรับไฟล์ JPG, PNG ขนาดไม่เกิน 2MB</p>
                            <input type="file" name="slip_image" id="slipImage" accept="image/jpeg,image/png,image/jpg"
                                hidden required>
                            <button type="button" class="btn btn-primary"
                                onclick="document.getElementById('slipImage').click()">
                                <i class="fas fa-image me-2"></i>เลือกไฟล์
                            </button>
                        </div>

                        <div id="previewContainer" style="display: none;" class="text-center mt-4">
                            <h5 class="fw-bold mb-3">ตัวอย่างสลิป</h5>
                            <img id="imagePreview" class="preview-image" alt="Preview">
                            <div class="mt-3">
                                <button type="button" class="btn btn-outline-danger" onclick="removeImage()">
                                    <i class="fas fa-trash me-2"></i>เลือกใหม่
                                </button>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-success btn-lg w-100" id="submitBtn" disabled>
                                <i class="fas fa-check-circle me-2"></i>ยืนยันการแจ้งชำระเงิน
                            </button>
                        </div>
                    </form>

                    @if ($order->payment && $order->payment->slip_image)
                        <div class="alert alert-warning mt-4">
                            <div class="d-flex">
                                <i class="fas fa-info-circle fa-2x me-3"></i>
                                <div>
                                    <h6 class="fw-bold">คุณได้อัพโหลดสลิปแล้ว</h6>
                                    <p class="mb-0 small">หากต้องการแก้ไข สามารถอัพโหลดรูปใหม่ทับรูปเดิมได้ทันที
                                        หรือรอเจ้าหน้าที่ตรวจสอบ</p>
                                </div>
                            </div>
                        </div>
                        <div class="text-center mt-3">
                            <small class="text-muted">สลิปล่าสุด:</small><br>
                            <img src="{{ asset('storage/' . $order->payment->slip_image) }}" class="preview-image"
                                style="max-height: 200px;" alt="Slip">
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-4">
                <div class="payment-card" data-aos="fade-left" style="position: sticky; top: 100px;">
                    <h4 class="fw-bold mb-4">
                        <i class="fas fa-receipt me-2 text-primary"></i>สรุปคำสั่งซื้อ
                    </h4>

                    <div class="order-info-box">
                        <div class="info-item">
                            <span>หมายเลขคำสั่งซื้อ:</span>
                            <strong>{{ $order->order_number }}</strong>
                        </div>

                        <div class="info-item">
                            <span>ชื่อลูกค้า:</span>
                            <strong>{{ $order->customer_name }}</strong>
                        </div>

                        <div class="info-item">
                            <span>รายการอาหาร:</span>
                            <strong>{{ $order->orderItems->count() }} รายการ</strong>
                        </div>

                        <hr class="border-white opacity-50">

                        <div class="info-item">
                            <span>ค่าอาหาร:</span>
                            <strong>฿{{ number_format($order->subtotal, 2) }}</strong>
                        </div>

                        <div class="info-item">
                            <span>VAT (7%):</span>
                            <strong>฿{{ number_format($order->tax, 2) }}</strong>
                        </div>

                        @if ($order->delivery_fee > 0)
                            <div class="info-item">
                                <span>ค่าจัดส่ง:</span>
                                <strong>฿{{ number_format($order->delivery_fee, 2) }}</strong>
                            </div>
                        @endif

                        <div class="info-item mt-2 pt-2 border-top border-white">
                            <span class="fw-bold h5">ยอดชำระ:</span>
                            <strong class="text-danger h4">฿{{ number_format($order->total, 2) }}</strong>
                        </div>
                    </div>

                    <div class="mt-4 d-grid gap-2">
                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline-primary">
                            <i class="fas fa-list me-2"></i>ดูรายการอาหาร
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-home me-2"></i>กลับหน้าแรก
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        const uploadArea = document.getElementById('uploadArea');
        const fileInput = document.getElementById('slipImage');
        const previewContainer = document.getElementById('previewContainer');
        const imagePreview = document.getElementById('imagePreview');
        const submitBtn = document.getElementById('submitBtn');

        // Click to upload
        uploadArea.addEventListener('click', () => {
            fileInput.click();
        });

        // Drag and drop events
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            uploadArea.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, unhighlight, false);
        });

        function highlight(e) {
            uploadArea.classList.add('dragover');
        }

        function unhighlight(e) {
            uploadArea.classList.remove('dragover');
        }

        uploadArea.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            if (files.length > 0) {
                fileInput.files = files;
                handleFileSelect();
            }
        }

        // File input change
        fileInput.addEventListener('change', handleFileSelect);

        function handleFileSelect() {
            const file = fileInput.files[0];

            if (file) {
                // Validate file type
                if (!file.type.match('image/(jpeg|jpg|png)')) {
                    Swal.fire({
                        icon: 'error',
                        title: 'ไฟล์ไม่ถูกต้อง',
                        text: 'กรุณาเลือกไฟล์รูปภาพ JPG หรือ PNG เท่านั้น'
                    });
                    return;
                }

                // Validate file size (2MB)
                if (file.size > 2 * 1024 * 1024) {
                    Swal.fire({
                        icon: 'error',
                        title: 'ไฟล์ใหญ่เกินไป',
                        text: 'กรุณาเลือกไฟล์ที่มีขนาดไม่เกิน 2MB'
                    });
                    return;
                }

                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    previewContainer.style.display = 'block';
                    uploadArea.style.display = 'none'; // ซ่อนพื้นที่อัพโหลดเมื่อเลือกรูปแล้ว
                    submitBtn.disabled = false;
                };
                reader.readAsDataURL(file);
            }
        }

        function removeImage() {
            fileInput.value = '';
            previewContainer.style.display = 'none';
            uploadArea.style.display = 'block'; // แสดงพื้นที่อัพโหลดกลับมา
            submitBtn.disabled = true;
        }

        function copyAccountNumber() {
            const accountNumber = document.getElementById('accountNumber').innerText;
            navigator.clipboard.writeText(accountNumber).then(() => {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                });

                Toast.fire({
                    icon: 'success',
                    title: 'คัดลอกเลขบัญชีแล้ว'
                });
            });
        }

        // Form submit
        $('#uploadForm').submit(function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'กำลังอัพโหลด...',
                html: 'กรุณารอสักครู่ ระบบกำลังบันทึกข้อมูล',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            this.submit();
        });
    </script>
@endsection
