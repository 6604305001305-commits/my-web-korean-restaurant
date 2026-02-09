@extends('layouts.app')

@section('title', 'ชำระเงิน - Korean Restaurant')

@section('styles')
    <style>
        .checkout-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            padding: 3rem 0;
            color: white;
        }

        .checkout-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3rem;
            position: relative;
        }

        .checkout-steps::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 2px;
            background: #e0e0e0;
            z-index: 0;
        }

        .step {
            flex: 1;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .step-circle {
            width: 40px;
            height: 40px;
            background: white;
            border: 3px solid #e0e0e0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.5rem;
            font-weight: 700;
            transition: all 0.3s ease;
        }

        .step.active .step-circle {
            background: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
            transform: scale(1.2);
        }

        .step.completed .step-circle {
            background: #28a745;
            border-color: #28a745;
            color: white;
        }

        .checkout-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 3px solid var(--primary-color);
        }

        /* Order Type Button */
        .order-type-option {
            border: 2px solid #f0f0f0;
            border-radius: 20px;
            padding: 2rem 1rem;
            cursor: pointer;
            transition: all 0.4s;
            text-align: center;
            background: #fff;
            position: relative;
            overflow: hidden;
            height: 100%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .order-type-option:hover {
            transform: translateY(-5px);
            border-color: var(--primary-color);
            box-shadow: 0 15px 30px rgba(198, 40, 40, 0.15);
        }

        .order-type-option.selected {
            border: 2px solid var(--primary-color);
            background: linear-gradient(to bottom right, #fff5f5, #fff);
            box-shadow: 0 10px 25px rgba(198, 40, 40, 0.2);
        }

        .order-type-option.selected::before {
            content: '\f00c';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            position: absolute;
            top: 15px;
            right: 15px;
            color: #fff;
            background: var(--primary-color);
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .order-type-icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            color: #ccc;
            transition: all 0.3s;
        }

        .order-type-option.selected .order-type-icon {
            color: var(--primary-color);
            transform: scale(1.1);
        }

        /* Table Grid */
        .table-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            gap: 15px;
            padding: 10px;
        }

        .table-item {
            border: 2px solid #e0e0e0;
            border-radius: 16px;
            padding: 15px 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            background: white;
            position: relative;
            min-height: 180px;
        }

        .table-item i.main-icon {
            font-size: 2.5rem;
            margin-bottom: 5px;
            color: #28a745;
        }

        .table-item h5 {
            font-weight: 800;
            font-size: 1.2rem;
            margin: 5px 0;
            color: #333;
        }

        .seats-info {
            display: flex;
            align-items: center;
            color: #6c757d;
            font-size: 0.85rem;
            margin-bottom: 10px;
        }

        .seats-info i {
            margin-right: 5px;
            font-size: 1.2rem;
        }

        .status-btn {
            border-radius: 50px;
            padding: 5px 15px;
            font-size: 0.8rem;
            font-weight: bold;
            color: white;
            display: flex;
            align-items: center;
            gap: 5px;
            width: 80%;
            justify-content: center;
        }

        .click-hint {
            font-size: 0.7rem;
            color: #28a745;
            margin-top: 8px;
            font-weight: bold;
        }

        .table-item.available {
            border-color: #28a745;
        }

        .table-item.available:hover {
            background-color: #f0fff4;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.15);
        }

        .table-item.available .main-icon,
        .table-item.available .click-hint {
            color: #28a745;
        }

        .table-item.available .status-btn {
            background-color: #28a745;
        }

        .table-item.occupied {
            border-color: #dc3545;
            background-color: #fff5f5;
            cursor: not-allowed;
            opacity: 0.8;
        }

        .table-item.occupied .main-icon,
        .table-item.occupied h5 {
            color: #dc3545;
        }

        .table-item.occupied .status-btn {
            background-color: #dc3545;
        }

        .table-item.reserved {
            border-color: #ffc107;
            background-color: #fffbf0;
            cursor: not-allowed;
            opacity: 0.9;
        }

        .table-item.reserved .main-icon {
            color: #ffc107;
        }

        .table-item.reserved .status-btn {
            background-color: #ffc107;
            color: #333;
        }

        .table-item.reserved h5 {
            color: #d39e00;
        }

        .table-item.selected {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
        }

        .table-item.selected .main-icon,
        .table-item.selected h5,
        .table-item.selected .seats-info,
        .table-item.selected .click-hint {
            color: white !important;
        }

        .table-item.selected .status-btn {
            background-color: white;
            color: var(--primary-color);
        }

        /* Banner */
        .success-banner {
            background-color: #d1e7dd;
            border-left: 5px solid #198754;
            color: #0f5132;
            padding: 15px 25px;
            border-radius: 10px;
            display: none;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            animation: slideDown 0.5s ease-out;
        }

        .table-banner-btn {
            background: white;
            color: #dc3545;
            border: 1px solid #dc3545;
            padding: 6px 15px;
            border-radius: 50px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .table-banner-btn:hover {
            background: #dc3545;
            color: white;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* --- Payment Method Styles (New & Improved) --- */
        .payment-method {
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            padding: 1.5rem;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            margin-bottom: 1rem;
            position: relative;
            background: #fff;
            display: flex;
            /* ใช้ flex เพื่อจัด icon, text, radio */
            align-items: center;
        }

        .payment-method:hover {
            border-color: var(--primary-color);
            background: #fffcfc;
        }

        /* Selected State */
        .payment-method.selected {
            background-color: #fcebeb;
            /* สีพื้นหลังชมพูอ่อนแบบในรูป */
            border: 2px solid #c92a2a;
            /* เส้นขอบแดงเข้ม */
        }

        /* Payment Icon */
        .payment-icon {
            font-size: 2rem;
            margin-right: 1.5rem;
            min-width: 40px;
            text-align: center;
        }

        /* Custom Radio Button (วงกลมขวามือ) */
        .custom-radio {
            width: 24px;
            height: 24px;
            border: 2px solid #adb5bd;
            border-radius: 50%;
            margin-left: auto;
            /* ดันไปขวาสุด */
            position: relative;
            transition: all 0.2s;
        }

        /* Selected Radio */
        .payment-method.selected .custom-radio {
            border-color: #c92a2a;
            background-color: #c92a2a;
            /* ถมสีแดง */
        }

        .payment-method.selected .custom-radio::after {
            content: '\f00c';
            /* เครื่องหมายถูก */
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            color: white;
            font-size: 14px;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .payment-details {
            display: none;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px dashed #ccc;
        }

        .bank-info-box {
            background: #ffffff;
            border-radius: 10px;
            padding: 1.5rem;
            border: 1px solid #dee2e6;
            margin-bottom: 1rem;
        }

        .upload-box {
            border: 2px dashed #ccc;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            background: #f8f9fa;
            cursor: pointer;
            transition: 0.3s;
        }

        .upload-box:hover {
            border-color: var(--primary-color);
            background: #fff;
        }

        .preview-image {
            max-width: 100%;
            max-height: 200px;
            border-radius: 10px;
            margin-top: 10px;
            display: none;
        }

        .qr-container {
            text-align: center;
            background: white;
            padding: 1rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 1rem;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            padding: 0.8rem 1rem;
        }

        .order-summary-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .order-summary-item.total {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-top: 10px;
        }
    </style>
@endsection

@section('content')
    <div class="container mt-4" id="selectedTableBannerContainer">
        <div class="success-banner" id="successBanner">
            <div class="d-flex align-items-center">
                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                    style="width: 45px; height: 45px; font-size: 1.5rem;">
                    <i class="fas fa-check"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold">Success! คุณกำลังสั่งอาหารที่โต๊ะ: <span id="bannerTableNo"
                            class="text-dark">T-XX</span></h5>
                    <small>กรุณาเลือกรายการอาหารและชำระเงินที่เคาน์เตอร์หลังทานเสร็จ</small>
                </div>
            </div>
            <button class="table-banner-btn" type="button" onclick="cancelTableSelection()">
                <i class="fas fa-times me-1"></i> ยกเลิก
            </button>
        </div>
    </div>

    <div class="checkout-header">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3" data-aos="fade-up"><i class="fas fa-credit-card me-3"></i>ชำระเงิน</h1>
            <p class="lead mb-0" data-aos="fade-up" data-aos-delay="100">กรอกข้อมูลและเลือกวิธีการชำระเงิน</p>
        </div>
    </div>

    <div class="container my-5">
        <div class="checkout-steps" data-aos="fade-down">
            <div class="step completed">
                <div class="step-circle"><i class="fas fa-check"></i></div><small>เลือกเมนู</small>
            </div>
            <div class="step active">
                <div class="step-circle">2</div><small>ชำระเงิน</small>
            </div>
            <div class="step">
                <div class="step-circle">3</div><small>เสร็จสิ้น</small>
            </div>
        </div>

        <form action="{{ route('orders.store') }}" method="POST" id="checkoutForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="table_id" id="inputTableId">
            <input type="hidden" name="table_no" id="inputTableNo">
            <input type="hidden" name="order_type" id="orderType" value="{{ session('order_type', 'online') }}">

            <div class="row">
                <div class="col-lg-8">
                    <div class="checkout-card" data-aos="fade-up">
                        <h3 class="section-title"><i class="fas fa-shopping-bag me-2"></i>ประเภทการสั่งซื้อ</h3>
                        <div class="row g-4" id="orderTypeContainer">
                            <div class="col-md-6" id="dineInCol">
                                <div class="order-type-option {{ session('order_type') == 'dine_in' ? 'selected' : '' }}"
                                    onclick="openTableModal()">
                                    <div class="order-type-icon"><i class="fas fa-utensils"></i></div>
                                    <h4 class="fw-bold mb-2">รับประทานที่ร้าน</h4>
                                    <p class="text-muted mb-0" id="tableDisplay">คลิกเพื่อเลือกโต๊ะที่นั่ง</p>
                                    <p class="text-success fw-bold mt-2 mb-0"><i
                                            class="fas fa-check-circle me-1"></i>ฟรีค่าจัดส่ง</p>
                                </div>
                            </div>
                            <div class="col-md-6" id="takeawayCol">
                                <div class="order-type-option {{ session('order_type') != 'dine_in' ? 'selected' : '' }}"
                                    onclick="selectTakeaway()">
                                    <div class="order-type-icon"><i class="fas fa-motorcycle"></i></div>
                                    <h4 class="fw-bold mb-2">สั่งกลับบ้าน</h4>
                                    <p class="text-muted mb-0">จัดส่งถึงบ้านคุณ</p>
                                    <p class="text-primary fw-bold mt-2 mb-0"><i
                                            class="fas fa-plus-circle me-1"></i>ค่าจัดส่ง ฿50</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="checkout-card" data-aos="fade-up" data-aos-delay="100">
                        <h3 class="section-title"><i class="fas fa-user me-2"></i>ข้อมูลผู้สั่ง</h3>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">ชื่อ-นามสกุล <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="customer_name"
                                    value="{{ Auth::user()->name ?? old('customer_name') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">เบอร์โทรศัพท์ <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" name="customer_phone"
                                    value="{{ old('customer_phone') }}" required>
                            </div>
                            <div class="col-12" id="deliveryAddressSection">
                                <label class="form-label fw-bold">ที่อยู่จัดส่ง <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="delivery_address" rows="3"
                                    placeholder="บ้านเลขที่, ถนน, ตำบล, อำเภอ, จังหวัด">{{ old('delivery_address') }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">หมายเหตุ (ถ้ามี)</label>
                                <textarea class="form-control" name="notes" rows="2" placeholder="เช่น ไม่เผ็ด, ไม่ใส่ผักชี...">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="checkout-card" data-aos="fade-up" data-aos-delay="200">
                        <h3 class="section-title"><i class="fas fa-credit-card me-2"></i>วิธีการชำระเงิน</h3>

                        <div id="payLaterGroup" style="display: none;">
                            <div class="payment-method selected" onclick="selectPayment('pay_later', this)">
                                <div class="payment-icon text-success"><i class="fas fa-cash-register"></i></div>
                                <div class="flex-grow-1">
                                    <h5 class="mb-1 fw-bold">ชำระเงินที่เคาน์เตอร์</h5>
                                    <p class="text-muted mb-0 small">ชำระเงินหลังจากรับประทานอาหารเสร็จสิ้น</p>
                                </div>
                                <div class="custom-radio"></div> <input type="radio" name="payment_method"
                                    value="pay_later" id="payment_pay_later" class="d-none">
                            </div>
                        </div>

                        <div id="onlinePaymentGroup">
                            <div class="payment-method selected" onclick="selectPayment('cash', this)">
                                <div class="payment-icon text-success"><i class="fas fa-money-bill-wave"></i></div>
                                <div class="flex-grow-1">
                                    <h5 class="mb-1 fw-bold">เงินสด (เก็บเงินปลายทาง)</h5>
                                    <p class="text-muted mb-0 small">ชำระเงินสดเมื่อได้รับสินค้า</p>
                                </div>
                                <div class="custom-radio"></div>
                                <input type="radio" name="payment_method" value="cash" id="payment_cash" checked
                                    class="d-none">
                            </div>

                            <div class="payment-method" onclick="selectPayment('bank_transfer', this)">
                                <div class="payment-icon text-primary"><i class="fas fa-university"></i></div>
                                <div class="flex-grow-1">
                                    <h5 class="mb-1 fw-bold">โอนเงินผ่านธนาคาร</h5>
                                    <p class="text-muted mb-0 small">โอนเงินเข้าบัญชีและแนบสลิปทันที</p>
                                </div>
                                <div class="custom-radio"></div>
                                <input type="radio" name="payment_method" value="bank_transfer" id="payment_bank"
                                    class="d-none">
                            </div>
                            <div class="payment-details" id="bank-details">
                                <div class="bank-info-box">
                                    <p class="mb-2"><strong>ธนาคารกรุงไทย</strong><br>เลขบัญชี: <span
                                            class="badge bg-secondary">808-0-70028-1</span><br>ชื่อบัญชี: Han-Sang (ฮันซัง
                                        - 한상) Restaurant
                                        <br>หรือ ชื่อบัญชี: ธนธร ขวัญช่วย
                                    </p>
                                    <div class="upload-box" onclick="document.getElementById('bankSlipInput').click()"><i
                                            class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                                        <p class="mb-0 small">คลิกแนบสลิป</p><input type="file" name="slip_image_bank"
                                            id="bankSlipInput" hidden onchange="previewSlip(this, 'bankPreview')">
                                    </div>
                                    <img id="bankPreview" class="preview-image mx-auto d-block">
                                </div>
                            </div>

                            <div class="payment-method" onclick="selectPayment('promptpay', this)">
                                <div class="payment-icon text-info"><i class="fas fa-qrcode"></i></div>
                                <div class="flex-grow-1">
                                    <h5 class="mb-1 fw-bold">พร้อมเพย์ (QR Code)</h5>
                                    <p class="text-muted mb-0 small">สแกน QR และแนบสลิป</p>
                                </div>
                                <div class="custom-radio"></div>
                                <input type="radio" name="payment_method" value="promptpay" id="payment_promptpay"
                                    class="d-none">
                            </div>
                            <div class="payment-details" id="promptpay-details">
                                <div class="bank-info-box text-center">
                                    <div class="qr-container">
                                        @php
                                            $total =
                                                $subtotal +
                                                $tax +
                                                (session('order_type') == 'dine_in' ? 0 : $deliveryFee);
                                            $promptpayService = new \App\Services\PromptPayService();
                                            $qrCode = $promptpayService->generateQR(
                                                config('payment.promptpay_phone', '0812345678'),
                                                $total,
                                            );
                                        @endphp
                                        {!! $qrCode !!}
                                    </div>
                                    <p class="fw-bold text-danger mt-2">ยอดชำระ: ฿<span
                                            class="dynamic-total">{{ number_format($total, 2) }}</span></p>
                                    <div class="upload-box"
                                        onclick="document.getElementById('promptpaySlipInput').click()"><i
                                            class="fas fa-cloud-upload-alt fa-2x text-muted"></i>
                                        <p class="mb-0 small">คลิกแนบสลิป</p><input type="file"
                                            name="slip_image_promptpay" id="promptpaySlipInput" hidden
                                            onchange="previewSlip(this, 'promptpayPreview')">
                                    </div>
                                    <img id="promptpayPreview" class="preview-image mx-auto d-block">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="checkout-card" data-aos="fade-left" style="position: sticky; top: 100px;">
                        <h3 class="section-title"><i class="fas fa-receipt me-2"></i>สรุปคำสั่งซื้อ</h3>
                        <div class="mb-3">
                            @foreach ($cart as $item)
                                <div class="d-flex justify-content-between mb-2">
                                    <div><strong>{{ $item['name'] }}</strong><br><small
                                            class="text-muted">x{{ $item['quantity'] }}</small></div>
                                    <div class="text-end"><strong
                                            class="text-primary">฿{{ number_format($item['price'] * $item['quantity'], 2) }}</strong>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <hr>
                        <div class="order-summary-item">
                            <span>ราคารวม</span><strong>฿{{ number_format($subtotal, 2) }}</strong>
                        </div>
                        <div class="order-summary-item"><span>ภาษี
                                (7%)</span><strong>฿{{ number_format($tax, 2) }}</strong></div>
                        <div class="order-summary-item"><span>ค่าจัดส่ง</span><strong
                                id="deliveryFeeText">฿{{ number_format(session('order_type') == 'dine_in' ? 0 : $deliveryFee, 2) }}</strong>
                        </div>
                        <div class="order-summary-item total"><span>ยอดรวมสุทธิ</span><span
                                id="grandTotal">฿{{ number_format($total + (session('order_type') == 'dine_in' ? 0 : $deliveryFee), 2) }}</span>
                        </div>
                        <hr>
                        <button type="submit" class="btn btn-primary btn-lg w-100 mb-2"><i
                                class="fas fa-check-circle me-2"></i>ยืนยันการสั่งซื้อ</button>
                        <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary w-100"><i
                                class="fas fa-arrow-left me-2"></i>กลับไปแก้ไขตะกร้า</a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="modal fade" id="tableSelectionModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                <div class="modal-header border-0 bg-white rounded-top-4 pb-0">
                    <h5 class="modal-title fw-bold text-dark"><i
                            class="fas fa-chair me-2 text-primary"></i>เลือกโต๊ะที่นั่ง</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 bg-white">
                    <p class="text-center text-muted mb-4">กรุณาเลือกหมายเลขโต๊ะที่คุณนั่งอยู่</p>

                    <div class="table-grid">
                        @foreach ($tables as $table)
                            @php
                                $status = $table->status;
                                $isAvailable = $status == 'available';
                            @endphp

                            <div class="table-item {{ $status }}"
                                onclick="{{ $isAvailable ? "selectTable(this, {$table->id}, '{$table->table_number}')" : '' }}">
                                <i class="fas fa-chair main-icon"></i>
                                <h5>{{ $table->table_number }}</h5>
                                <div class="seats-info"><i class="fas fa-user-friends"></i> {{ $table->seats }} ที่นั่ง
                                </div>
                                <div class="status-btn">
                                    @if ($status == 'available')
                                        <i class="fas fa-check-circle"></i> ว่าง
                                    @elseif($status == 'occupied')
                                        <i class="fas fa-times-circle"></i> ไม่ว่าง
                                    @elseif($status == 'reserved')
                                        <i class="fas fa-clock"></i> จองแล้ว
                                    @endif
                                </div>
                                @if ($isAvailable)
                                    <span class="click-hint">คลิกเพื่อเลือก</span>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <input type="hidden" id="tempTableId">
                    <input type="hidden" id="tempTableNo">
                </div>
                <div class="modal-footer border-0 d-flex justify-content-between p-3 bg-white">
                    <button type="button" class="btn btn-light rounded-pill px-4"
                        data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="button" class="btn btn-primary rounded-pill px-4" onclick="confirmTableSelection()"
                        disabled id="confirmTableBtn">
                        <i class="fas fa-check me-2"></i>ยืนยันการเลือกโต๊ะ
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            if ("{{ session('order_type') }}" === 'dine_in') {
                // Logic ถ้า refresh หน้าแล้วเป็น dine_in
            } else {
                selectTakeaway();
            }
        });

        function selectTakeaway() {
            $('#orderType').val('online');
            $('#takeawayCol').addClass('selected').show();
            $('#dineInCol').removeClass('selected').removeClass('col-md-12').addClass('col-md-6');
            $('#successBanner').hide();
            $('#tableDisplay').text('คลิกเพื่อเลือกโต๊ะที่นั่ง');
            $('#inputTableId').val('');
            $('#deliveryAddressSection').slideDown();
            $('#deliveryFeeText').text('฿50.00');
            updateTotal(50);
            $('#payLaterGroup').slideUp();
            $('#onlinePaymentGroup').slideDown();

            // Auto Select Cash
            selectPayment('cash', $('#payment_cash').closest('.payment-method'));
        }

        function openTableModal() {
            $('#tableSelectionModal').modal('show');
        }

        function selectTable(element, id, name) {
            $('.table-item').removeClass('selected');
            $(element).addClass('selected');
            $('#tempTableId').val(id);
            $('#tempTableNo').val(name);
            $('#confirmTableBtn').prop('disabled', false);
        }

        function confirmTableSelection() {
            const id = $('#tempTableId').val();
            const name = $('#tempTableNo').val();
            if (!id) return;

            $('#inputTableId').val(id);
            $('#inputTableNo').val(name);
            $('#orderType').val('dine_in');

            $('#takeawayCol').hide();
            $('#dineInCol').removeClass('col-md-6').addClass('col-md-12').find('.order-type-option').addClass('selected');

            $('#bannerTableNo').text(name);
            $('#successBanner').css('display', 'flex');

            $('#deliveryAddressSection').slideUp();
            $('#deliveryFeeText').text('฿0.00');
            updateTotal(0);

            $('#onlinePaymentGroup').slideUp();
            $('#payLaterGroup').slideDown();

            // Auto Select Pay Later
            selectPayment('pay_later', $('#payment_pay_later').closest('.payment-method'));

            $('#tableSelectionModal').modal('hide');

            Swal.fire({
                icon: 'success',
                title: 'เลือกโต๊ะสำเร็จ!',
                text: 'คุณกำลังสั่งอาหารที่โต๊ะ ' + name,
                timer: 1500,
                showConfirmButton: false,
                toast: true,
                position: 'top'
            });
        }

        function cancelTableSelection() {
            selectTakeaway();
            $('#dineInCol .order-type-option').removeClass('selected');
        }

        function updateTotal(fee) {
            const sub = {{ $subtotal }};
            const tax = {{ $tax }};
            const total = sub + tax + fee;
            $('#grandTotal').text('฿' + total.toFixed(2));
            $('.dynamic-total').text(total.toFixed(2));
        }

        function selectPayment(method, element) {
            // Reset Styles
            $('.payment-method').removeClass('selected');
            $(element).addClass('selected');
            $('.payment-details').slideUp();

            // Check Radio
            $('#payment_' + method).prop('checked', true);

            // Show Details
            if (method === 'bank_transfer') $(element).next('#bank-details').slideDown();
            if (method === 'promptpay') $(element).next('#promptpay-details').slideDown();
        }

        function previewSlip(input, id) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#' + id).attr('src', e.target.result).show();
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function copyToClipboard(text) {
            navigator.clipboard.writeText(text);
            Swal.fire({
                icon: 'success',
                title: 'คัดลอกแล้ว',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 1500
            });
        }

        $('#checkoutForm').submit(function(e) {
            const type = $('#orderType').val();
            const addr = $('textarea[name="delivery_address"]').val();
            const tableId = $('#inputTableId').val();
            const method = $('input[name="payment_method"]:checked').val();

            if (type === 'online' && !addr) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'กรุณากรอกที่อยู่'
                });
                return false;
            }
            if (type === 'dine_in' && !tableId) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'กรุณาเลือกโต๊ะ'
                });
                return false;
            }
            if (method === 'bank_transfer' && !$('#bankSlipInput').val()) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'กรุณาแนบสลิป'
                });
                return false;
            }
            if (method === 'promptpay' && !$('#promptpaySlipInput').val()) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'กรุณาแนบสลิป'
                });
                return false;
            }

            Swal.fire({
                title: 'กำลังดำเนินการ...',
                didOpen: () => Swal.showLoading()
            });
        });
    </script>
@endsection
