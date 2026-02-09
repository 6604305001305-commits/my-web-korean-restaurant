@extends('layouts.app')

@section('title', 'ตะกร้าสินค้า - Korean Restaurant')

@section('styles')
    <style>
        .cart-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            padding: 3rem 0;
            color: white;
        }

        .cart-item {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .cart-item:hover {
            transform: translateX(5px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .cart-item-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .quantity-btn {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            border: 2px solid var(--primary-color);
            background: white;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .quantity-btn:hover {
            background: var(--primary-color);
            color: white;
        }

        .quantity-input {
            width: 50px;
            text-align: center;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 0.3rem;
            font-weight: 700;
        }

        .summary-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 100px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 0.8rem 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .summary-row.total {
            border-bottom: none;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-top: 1rem;
        }

        .empty-cart {
            text-align: center;
            padding: 5rem 2rem;
        }

        .empty-cart-icon {
            font-size: 8rem;
            color: #e0e0e0;
            margin-bottom: 2rem;
        }

        .remove-btn {
            color: #dc3545;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .remove-btn:hover {
            color: #bb2d3b;
            transform: scale(1.2);
        }
    </style>
@endsection

@section('content')
    <!-- Cart Header -->
    <div class="cart-header">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3" data-aos="fade-up">
                <i class="fas fa-shopping-cart me-3"></i>ตะกร้าสินค้า
            </h1>
            <p class="lead mb-0" data-aos="fade-up" data-aos-delay="100">
                ตรวจสอบรายการสั่งซื้อของคุณ
            </p>
        </div>
    </div>

    <div class="container my-5">
        @if (!empty($cart) && count($cart) > 0)
            <div class="row">
                <!-- Cart Items -->
                <div class="col-lg-8">
                    <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-right">
                        <h4 class="mb-0">รายการสินค้า ({{ count($cart) }} รายการ)</h4>
                        <button class="btn btn-outline-danger" onclick="clearCart()">
                            <i class="fas fa-trash me-2"></i>ล้างตะกร้า
                        </button>
                    </div>

                    @foreach ($cart as $id => $item)
                        <div class="cart-item" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <img src="{{ isset($item['image']) && $item['image'] ? asset('storage/' . $item['image']) : 'https://placehold.co/600x400?text=No+Image' }}"
                                        class="cart-item-img" alt="{{ $item['name'] }}">
                                    {{-- <img src="{{ isset($item['image']) && $item['image'] ? asset('storage/' . $item['image']) : 'https://placehold.co/600x400?text=No+Image' }}"
                                        alt="{{ $item['name'] }}" class="card-img-top"
                                        style="width: 100%; height: 100%; object-fit: cover;"
                                        onerror="this.src='https://placehold.co/600x400?text=No+Image'"> --}}
                                </div>

                                <div class="col">
                                    <h5 class="fw-bold mb-1">{{ $item['name'] }}</h5>
                                    <p class="text-muted small mb-2">{{ $item['name_en'] }}</p>
                                    <p class="text-primary fw-bold mb-0">
                                        ฿{{ number_format($item['price'], 2) }}
                                    </p>
                                </div>

                                <div class="col-auto">
                                    <div class="quantity-control">
                                        <button class="quantity-btn" onclick="updateQuantity({{ $id }}, -1)">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <input type="number" class="quantity-input" value="{{ $item['quantity'] }}"
                                            id="qty-{{ $id }}" min="1" readonly>
                                        <button class="quantity-btn" onclick="updateQuantity({{ $id }}, 1)">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="col-auto">
                                    <h5 class="fw-bold text-primary mb-0">
                                        ฿{{ number_format($item['price'] * $item['quantity'], 2) }}
                                    </h5>
                                </div>

                                <div class="col-auto">
                                    <i class="fas fa-times-circle fa-lg remove-btn"
                                        onclick="removeItem({{ $id }})"></i>
                                </div>
                            </div>

                            @if (!empty($item['special_instructions']))
                                <div class="row mt-3">
                                    <div class="col">
                                        <div class="alert alert-info mb-0">
                                            <i class="fas fa-info-circle me-2"></i>
                                            <strong>หมายเหตุ:</strong> {{ $item['special_instructions'] }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="summary-card" data-aos="fade-left">
                        <h4 class="fw-bold mb-4">สรุปคำสั่งซื้อ</h4>

                        <div class="summary-row">
                            <span>ราคารวม</span>
                            <span class="fw-bold">฿{{ number_format($total, 2) }}</span>
                        </div>

                        <div class="summary-row">
                            <span>ภาษี VAT (7%)</span>
                            <span class="fw-bold">฿{{ number_format($total * 0.07, 2) }}</span>
                        </div>

                        <div class="summary-row">
                            <span>ค่าจัดส่ง</span>
                            <span class="fw-bold">
                                @if (session('order_type') == 'dine_in')
                                    ฿0.00
                                @else
                                    ฿50.00
                                @endif
                            </span>
                        </div>

                        <div class="summary-row total">
                            <span>ยอดรวมทั้งสิ้น</span>
                            <span>
                                ฿{{ number_format($total + $total * 0.07 + (session('order_type') == 'dine_in' ? 0 : 50), 2) }}
                            </span>
                        </div>

                        <hr>

                        @if (session('table_number'))
                            <div class="alert alert-info">
                                <i class="fas fa-table me-2"></i>
                                สั่งอาหารที่โต๊ะ <strong>{{ session('table_number') }}</strong>
                            </div>
                        @endif

                        <a href="{{ route('orders.checkout') }}" class="btn btn-primary btn-lg w-100 mb-2">
                            <i class="fas fa-credit-card me-2"></i>ดำเนินการชำระเงิน
                        </a>

                        <a href="{{ route('menu.index') }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-arrow-left me-2"></i>เลือกเมนูเพิ่ม
                        </a>

                        <div class="mt-3 text-center">
                            <small class="text-muted">
                                <i class="fas fa-shield-alt me-1"></i>
                                การชำระเงินปลอดภัย 100%
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Empty Cart -->
            <div class="empty-cart" data-aos="zoom-in">
                <div class="empty-cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h2 class="fw-bold mb-3">ตะกร้าสินค้าว่างเปล่า</h2>
                <p class="text-muted mb-4">คุณยังไม่มีรายการสินค้าในตะกร้า<br>เริ่มสั่งอาหารเลย!</p>
                <a href="{{ route('menu.index') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-utensils me-2"></i>เลือกเมนูอาหาร
                </a>
            </div>
        @endif
    </div>
@endsection

@section('scripts')
    <script>
        function updateQuantity(itemId, change) {
            const input = $('#qty-' + itemId);
            let currentQty = parseInt(input.val());
            let newQty = currentQty + change;

            if (newQty < 1) {
                removeItem(itemId);
                return;
            }

            $.ajax({
                url: '{{ route('cart.update') }}',
                method: 'POST',
                data: {
                    item_id: itemId,
                    quantity: newQty,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    }
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'เกิดข้อผิดพลาด',
                        text: 'ไม่สามารถอัพเดทจำนวนได้',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2000
                    });
                }
            });
        }

        function removeItem(itemId) {
            Swal.fire({
                title: 'ยืนยันการลบ?',
                text: "คุณต้องการลบสินค้านี้ออกจากตะกร้าหรือไม่?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#c62828',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'ใช่, ลบเลย!',
                cancelButtonText: 'ยกเลิก'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('cart.remove') }}',
                        method: 'POST',
                        data: {
                            item_id: itemId,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'ลบสำเร็จ!',
                                    text: response.message,
                                    showConfirmButton: false,
                                    timer: 1500
                                }).then(() => {
                                    location.reload();
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'เกิดข้อผิดพลาด',
                                text: 'ไม่สามารถลบสินค้าได้',
                            });
                        }
                    });
                }
            });
        }

        function clearCart() {
            Swal.fire({
                title: 'ยืนยันการล้างตะกร้า?',
                text: "สินค้าทั้งหมดในตะกร้าจะถูกลบ",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#c62828',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'ใช่, ล้างเลย!',
                cancelButtonText: 'ยกเลิก'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('cart.clear') }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'ล้างสำเร็จ!',
                                    text: response.message,
                                    showConfirmButton: false,
                                    timer: 1500
                                }).then(() => {
                                    location.reload();
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'เกิดข้อผิดพลาด',
                                text: 'ไม่สามารถล้างตะกร้าได้',
                            });
                        }
                    });
                }
            });
        }
    </script>
@endsection
