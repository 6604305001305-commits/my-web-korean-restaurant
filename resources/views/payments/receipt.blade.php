<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ใบเสร็จ - {{ $order->order_number }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print {
                display: none;
            }

            body {
                margin: 0;
            }
        }

        body {
            font-family: 'Sarabun', sans-serif;
            background: #f5f5f5;
        }

        .receipt-container {
            max-width: 800px;
            margin: 2rem auto;
            background: white;
            padding: 3rem;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .receipt-header {
            text-align: center;
            border-bottom: 3px solid #c62828;
            padding-bottom: 2rem;
            margin-bottom: 2rem;
        }

        .receipt-logo {
            font-size: 3rem;
            color: #c62828;
            margin-bottom: 1rem;
        }

        .company-name {
            font-size: 2rem;
            font-weight: 700;
            color: #c62828;
            margin-bottom: 0.5rem;
        }

        .receipt-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-top: 1rem;
        }

        .info-section {
            margin-bottom: 2rem;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .info-label {
            font-weight: 600;
            color: #666;
        }

        .table-receipt {
            width: 100%;
            margin: 2rem 0;
        }

        .table-receipt th {
            background: #c62828;
            color: white;
            padding: 1rem;
            text-align: left;
        }

        .table-receipt td {
            padding: 1rem;
            border-bottom: 1px solid #e0e0e0;
        }

        .total-section {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            margin-top: 2rem;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            font-size: 1.1rem;
        }

        .total-row.grand-total {
            border-top: 2px solid #c62828;
            margin-top: 1rem;
            padding-top: 1rem;
            font-size: 1.5rem;
            font-weight: 700;
            color: #c62828;
        }

        .receipt-footer {
            text-align: center;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 2px dashed #ccc;
        }

        .qr-code {
            width: 150px;
            height: 150px;
            margin: 1rem auto;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
        }

        .stamp {
            width: 100px;
            height: 100px;
            border: 3px solid #c62828;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 1rem auto;
            font-weight: 700;
            color: #c62828;
            transform: rotate(-15deg);
        }
    </style>
</head>

<body>
    <div class="receipt-container">
        <!-- Header -->
        <div class="receipt-header">
            <div class="receipt-logo">🍜</div>
            <div class="company-name">Han-Sang (ฮันซัง - 한상) Restaurant</div>
            <p class="mb-0">95 ม.3 พุนพิน สุราษฯ 84130</p>
            <p class="mb-0">โทร: 082-123-4348 | อีเมล: wednesday.officialx@gmail.com</p>
            <p class="mb-0">เลขประจำตัวผู้เสียภาษี: 0-1234-56789-01-2</p>
            <h3 class="receipt-title mt-3">ใบเสร็จรับเงิน / RECEIPT</h3>
        </div>

        <!-- Order Information -->
        <div class="row info-section">
            <div class="col-6">
                <div class="info-row">
                    <span class="info-label">เลขที่ใบเสร็จ:</span>
                    <strong>{{ $order->order_number }}</strong>
                </div>
                <div class="info-row">
                    <span class="info-label">วันที่:</span>
                    <strong>{{ $order->created_at->format('d/m/Y H:i') }}</strong>
                </div>
                <div class="info-row">
                    <span class="info-label">ประเภทการสั่ง:</span>
                    <strong>
                        @if ($order->order_type == 'online')
                            สั่งกลับบ้าน
                        @else
                            รับประทานที่ร้าน
                            @if ($order->table)
                                (โต๊ะ {{ $order->table->table_number }})
                            @endif
                        @endif
                    </strong>
                </div>
            </div>

            <div class="col-6">
                <div class="info-row">
                    <span class="info-label">ชื่อผู้สั่ง:</span>
                    <strong>{{ $order->customer_name }}</strong>
                </div>
                <div class="info-row">
                    <span class="info-label">เบอร์โทร:</span>
                    <strong>{{ $order->customer_phone }}</strong>
                </div>
                @if ($order->delivery_address)
                    <div class="info-row">
                        <span class="info-label">ที่อยู่จัดส่ง:</span>
                        <strong>{{ $order->delivery_address }}</strong>
                    </div>
                @endif
            </div>
        </div>

        <!-- Order Items Table -->
        <table class="table-receipt">
            <thead>
                <tr>
                    <th style="width: 50px;">ลำดับ</th>
                    <th>รายการ</th>
                    <th style="width: 100px; text-align: center;">จำนวน</th>
                    <th style="width: 120px; text-align: right;">ราคา/หน่วย</th>
                    <th style="width: 120px; text-align: right;">รวม</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->orderItems as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $item->menuItem->name }}</strong>
                            @if ($item->special_instructions)
                                <br><small class="text-muted">หมายเหตุ: {{ $item->special_instructions }}</small>
                            @endif
                        </td>
                        <td style="text-align: center;">{{ $item->quantity }}</td>
                        <td style="text-align: right;">{{ number_format($item->price, 2) }}</td>
                        <td style="text-align: right;"><strong>{{ number_format($item->subtotal, 2) }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Total Section -->
        <div class="total-section">
            <div class="total-row">
                <span>รวมเป็นเงิน:</span>
                <span>{{ number_format($order->subtotal, 2) }} บาท</span>
            </div>
            <div class="total-row">
                <span>ภาษีมูลค่าเพิ่ม 7%:</span>
                <span>{{ number_format($order->tax, 2) }} บาท</span>
            </div>
            @if ($order->delivery_fee > 0)
                <div class="total-row">
                    <span>ค่าจัดส่ง:</span>
                    <span>{{ number_format($order->delivery_fee, 2) }} บาท</span>
                </div>
            @endif
            <div class="total-row grand-total">
                <span>รวมทั้งสิ้น:</span>
                <span>{{ number_format($order->total, 2) }} บาท</span>
            </div>
        </div>

        <!-- Payment Information -->
        @if ($order->payment)
            <div class="info-section mt-4">
                <h5 class="fw-bold mb-3">ข้อมูลการชำระเงิน</h5>
                <div class="info-row">
                    <span class="info-label">วิธีการชำระเงิน:</span>
                    <strong>
                        @if ($order->payment->payment_method == 'cash')
                            เงินสด
                        @elseif($order->payment->payment_method == 'bank_transfer')
                            โอนเงินผ่านธนาคาร
                        @elseif($order->payment->payment_method == 'promptpay')
                            พร้อมเพย์
                        @elseif($order->payment->payment_method == 'credit_card')
                            บัตรเครดิต/เดบิต
                        @endif
                    </strong>
                </div>
                <div class="info-row">
                    <span class="info-label">สถานะการชำระเงิน:</span>
                    <strong>
                        @if ($order->payment->payment_status == 'paid')
                            <span style="color: #28a745;">✓ ชำระเงินแล้ว</span>
                        @else
                            <span style="color: #ffc107;">รอชำระเงิน</span>
                        @endif
                    </strong>
                </div>
                @if ($order->payment->paid_at)
                    <div class="info-row">
                        <span class="info-label">วันที่ชำระเงิน:</span>
                        <strong>{{ $order->payment->paid_at->format('d/m/Y H:i') }}</strong>
                    </div>
                @endif
            </div>
        @endif

        <!-- Footer -->
        <div class="receipt-footer">
            @if ($order->payment && $order->payment->payment_status == 'paid')
                <div class="stamp">
                    <div>
                        ชำระแล้ว<br>
                        <small>PAID</small>
                    </div>
                </div>
            @endif

            <p class="mt-4 mb-2"><strong>ขอบคุณที่ใช้บริการ</strong></p>
            <p class="text-muted mb-4">Thank you for your order!</p>

            <p class="text-muted small mb-0">
                ใบเสร็จนี้ออกโดยระบบอัตโนมัติ<br>
                หากมีข้อสงสัยกรุณาติดต่อ: 082-123-4348
            </p>
        </div>

        <!-- Print Button -->
        <div class="text-center mt-4 no-print">
            <button onclick="window.print()" class="btn btn-primary btn-lg me-2">
                <i class="fas fa-print"></i> พิมพ์ใบเสร็จ
            </button>
            <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-lg">
                <i class="fas fa-home"></i> กลับหน้าแรก
            </a>
        </div>
    </div>

    <script src="https://kit.fontawesome.com/your-code.js" crossorigin="anonymous"></script>
</body>

</html>
