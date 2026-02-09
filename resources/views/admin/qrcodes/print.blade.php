<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>พิมพ์ QR Code - Korean Restaurant</title>
    <style>
        @page {
            size: A4;
            margin: 1cm;
        }
        
        @media print {
            .no-print { display: none; }
            .page-break { page-break-after: always; }
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Sarabun', sans-serif;
        }
        
        .print-container {
            width: 100%;
            padding: 20px;
        }
        
        .qr-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 40px;
            margin-bottom: 40px;
        }
        
        .qr-item {
            border: 3px solid #d32f2f;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            background: white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        
        .restaurant-name {
            font-size: 28px;
            font-weight: 700;
            color: #d32f2f;
            margin-bottom: 10px;
        }
        
        .table-number {
            font-size: 48px;
            font-weight: 700;
            color: #212121;
            margin: 20px 0;
        }
        
        .qr-code {
            width: 280px;
            height: 280px;
            margin: 20px auto;
            padding: 10px;
            background: white;
            border: 2px solid #e0e0e0;
        }
        
        .qr-code img {
            width: 100%;
            height: 100%;
        }
        
        .instructions {
            font-size: 18px;
            color: #666;
            margin-top: 15px;
            line-height: 1.6;
        }
        
        .seats-info {
            display: inline-block;
            background: #f5f5f5;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 16px;
            font-weight: 600;
            margin: 10px 0;
        }
        
        .scan-icon {
            font-size: 40px;
            color: #4caf50;
            margin: 10px 0;
        }
        
        .footer-text {
            text-align: center;
            color: #999;
            font-size: 14px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px dashed #ddd;
        }
        
        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 30px;
            background: #d32f2f;
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(211, 47, 47, 0.3);
            z-index: 1000;
        }
        
        .print-button:hover {
            background: #b71c1c;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <button class="print-button no-print" onclick="window.print()">
        🖨️ พิมพ์ QR Code
    </button>

    <div class="print-container">
        @foreach($tables->chunk(4) as $chunkIndex => $chunk)
            @if($chunkIndex > 0)
                <div class="page-break"></div>
            @endif
            
            <div class="qr-grid">
                @foreach($chunk as $table)
                <div class="qr-item">
                    <div class="restaurant-name">
                        🍜 Korean Restaurant
                    </div>
                    
                    <div class="table-number">
                        โต๊ะ {{ $table->table_number }}
                    </div>
                    
                    <div class="seats-info">
                        👥 {{ $table->seats }} ที่นั่ง
                    </div>
                    
                    <div class="qr-code">
                        <img src="{{ route('admin.qrcodes.generate', $table->id) }}" alt="QR Code">
                    </div>
                    
                    <div class="scan-icon">
                        📱
                    </div>
                    
                    <div class="instructions">
                        <strong>สแกนเพื่อสั่งอาหาร</strong><br>
                        Scan to Order
                    </div>
                    
                    <div class="footer-text">
                        เปิดทุกวัน 11:00 - 22:00 น.<br>
                        โทร: 02-123-4567
                    </div>
                </div>
                @endforeach
            </div>
        @endforeach
    </div>

    <script>
        // Auto print after page load (optional)
        // window.onload = function() {
        //     setTimeout(() => window.print(), 500);
        // }
    </script>
</body>
</html>