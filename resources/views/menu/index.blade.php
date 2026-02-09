@extends('layouts.app')

@section('title', 'เมนูอาหาร - Korean Restaurant')

@section('styles')
    <style>
        .menu-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            padding: 4rem 0 2rem;
            color: white;
        }

        .filter-section {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 80px;
        }

        .filter-title {
            font-weight: 700;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--primary-color);
        }

        /* --- Updated Category Styles --- */
        .category-filter {
            cursor: pointer;
            padding: 0.6rem 0.8rem;
            border-radius: 12px;
            transition: all 0.2s ease;
            margin-bottom: 0.8rem;
            border: 1px solid transparent;
            display: flex;
            align-items: center;
            /* จัดรูปและข้อความให้อยู่กึ่งกลางแนวตั้ง */
            background-color: #fff;
        }

        .category-filter:hover {
            background: #f8f9fa;
            border-color: #e9ecef;
            transform: translateX(5px);
        }

        .category-filter.active {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            border-color: transparent;
            box-shadow: 0 4px 10px rgba(var(--primary-rgb), 0.3);
        }

        /* Style สำหรับรูปภาพหมวดหมู่ */
        .category-thumb {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            object-fit: cover;
            margin-right: 12px;
            background-color: #f1f1f1;
            border: 2px solid #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            transition: all 0.2s;
        }

        .category-filter:hover .category-thumb {
            transform: scale(1.05);
        }

        /* Style สำหรับปุ่ม "ทั้งหมด" ให้มีไอคอนตรงกลางสวยๆ */
        .category-icon-wrapper {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            background-color: #f8f9fa;
            color: var(--primary-color);
            font-size: 1.2rem;
            border: 2px solid #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .category-filter.active .category-icon-wrapper {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            border-color: rgba(255, 255, 255, 0.3);
        }

        /* --------------------------- */

        .menu-card {
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
            cursor: pointer;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .menu-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .menu-img-wrapper {
            position: relative;
            overflow: hidden;
            height: 250px;
        }

        .menu-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .menu-card:hover .menu-img-wrapper img {
            transform: scale(1.1);
        }

        .menu-badges {
            position: absolute;
            top: 15px;
            right: 15px;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            border-radius: 50px;
            padding: 0.8rem 3rem 0.8rem 1.5rem;
            border: 2px solid #e0e0e0;
            transition: all 0.3s ease;
        }

        .search-box input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(var(--primary-rgb), 0.25);
        }

        .search-box button {
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            border-radius: 50%;
            width: 40px;
            height: 40px;
        }

        .dietary-filter {
            display: flex;
            gap: 1rem;
        }

        .dietary-btn {
            flex: 1;
            padding: 0.8rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }

        .dietary-btn:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .dietary-btn.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .price-badge {
            position: absolute;
            bottom: 15px;
            left: 15px;
            background: rgba(255, 255, 255, 0.95);
            color: var(--primary-color);
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-weight: 800;
            font-size: 1.1rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        /* Custom Pagination */
        .custom-pagination .pagination {
            justify-content: center;
            gap: 8px;
            margin-top: 2rem;
        }

        .custom-pagination .page-item .page-link {
            border: none;
            border-radius: 50%;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #555;
            font-weight: 600;
            background: white;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .custom-pagination .page-item:first-child .page-link,
        .custom-pagination .page-item:last-child .page-link {
            border-radius: 50px;
            width: auto;
            padding: 0 20px;
        }

        .custom-pagination .page-item .page-link:hover {
            background: #f8f9fa;
            color: var(--primary-color);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        }

        .custom-pagination .page-item.active .page-link {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            box-shadow: 0 5px 15px rgba(var(--primary-rgb), 0.4);
            transform: scale(1.1);
        }

        .custom-pagination .page-item.disabled .page-link {
            background: #f1f1f1;
            color: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
    </style>
@endsection

@section('content')
    <div class="menu-header">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3" data-aos="fade-up">เมนูอาหาร</h1>
            <p class="lead mb-0" data-aos="fade-up" data-aos-delay="100">
                เลือกเมนูอาหารเกาหลีแสนอร่อยของเรา
            </p>
        </div>
    </div>

    <div class="container my-5">
        <div class="row">
            <div class="col-lg-3 mb-4">
                <div class="filter-section" data-aos="fade-right">
                    <div class="search-box mb-4">
                        <form action="{{ route('menu.index') }}" method="GET" id="searchForm">
                            <input type="text" name="search" class="form-control" placeholder="ค้นหาเมนู..."
                                value="{{ request('search') }}">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>

                    <h5 class="filter-title">หมวดหมู่</h5>
                    <div class="mb-4">
                        <div class="category-filter {{ !request('category') ? 'active' : '' }}"
                            onclick="filterCategory('')">
                            <div class="category-icon-wrapper">
                                <i class="fas fa-th"></i>
                            </div>
                            <span class="fw-bold">ทั้งหมด</span>
                            <span
                                class="badge {{ !request('category') ? 'bg-white text-dark' : 'bg-light text-dark' }} ms-auto shadow-sm">
                                {{ $categories->sum('active_menu_items_count') }}
                            </span>
                        </div>

                        @foreach ($categories as $category)
                            <div class="category-filter {{ request('category') == $category->id ? 'active' : '' }}"
                                onclick="filterCategory({{ $category->id }})">

                                <img src="{{ $category->image ? asset('storage/' . $category->image) : 'https://placehold.co/100x100?text=No+Img' }}"
                                    alt="{{ $category->name }}" class="category-thumb"
                                    onerror="this.src='https://placehold.co/100x100?text=No+Img'">

                                <span class="fw-bold">{{ $category->name }}</span>

                                <span
                                    class="badge {{ request('category') == $category->id ? 'bg-white text-dark' : 'bg-light text-dark' }} ms-auto shadow-sm">
                                    {{ $category->active_menu_items_count }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <h5 class="filter-title">ตัวกรอง</h5>
                    <div class="dietary-filter mb-3">
                        <div class="dietary-btn {{ request('vegetarian') ? 'active' : '' }}"
                            onclick="toggleFilter('vegetarian')">
                            <i class="fas fa-leaf d-block mb-2"></i>
                            <small>เจ/มังสวิรัติ</small>
                        </div>
                        <div class="dietary-btn {{ request('spicy') ? 'active' : '' }}" onclick="toggleFilter('spicy')">
                            <i class="fas fa-fire d-block mb-2"></i>
                            <small>เผ็ด</small>
                        </div>
                    </div>

                    <button class="btn btn-outline-danger w-100 rounded-pill" onclick="resetFilters()">
                        <i class="fas fa-redo me-2"></i>ล้างตัวกรอง
                    </button>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-left">
                    <h4 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-utensils me-2 text-primary"></i>รายการอาหาร
                    </h4>
                    <span class="text-muted">แสดง {{ $menuItems->count() }} จาก {{ $menuItems->total() }} รายการ</span>
                </div>

                @if ($menuItems->count() > 0)
                    <div class="row g-4">
                        @foreach ($menuItems as $index => $item)
                            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                                <div class="card menu-card" onclick="showMenuDetail({{ $item->id }})">
                                    <div class="menu-img-wrapper">
                                        <img src="{{ $item->image ? asset('storage/' . $item->image) : 'https://placehold.co/600x400?text=No+Image' }}"
                                            alt="{{ $item->name }}" class="card-img-top"
                                            style="width: 100%; height: 100%; object-fit: cover;"
                                            onerror="this.src='https://placehold.co/600x400?text=No+Image'">

                                        <div class="menu-badges">
                                            @if ($item->is_popular)
                                                <span class="badge bg-warning text-dark shadow-sm">
                                                    <i class="fas fa-star me-1"></i>ยอดนิยม
                                                </span>
                                            @endif
                                            @if ($item->is_spicy)
                                                <span class="badge bg-danger shadow-sm">
                                                    <i class="fas fa-fire me-1"></i>เผ็ด
                                                </span>
                                            @endif
                                            @if ($item->is_vegetarian)
                                                <span class="badge bg-success shadow-sm">
                                                    <i class="fas fa-leaf me-1"></i>เจ
                                                </span>
                                            @endif
                                        </div>

                                        <div class="price-badge">
                                            ฿{{ number_format($item->price, 0) }}
                                        </div>
                                    </div>

                                    <div class="card-body">
                                        <h5 class="card-title fw-bold mb-1">{{ $item->name }}</h5>
                                        <p class="text-muted small mb-2">
                                            <i class="fas fa-tag me-1 text-secondary"></i>{{ $item->category->name }}
                                        </p>
                                        <p class="card-text small text-muted mb-3" style="min-height: 40px;">
                                            {{ Str::limit($item->description, 50) }}
                                        </p>

                                        <button class="btn btn-primary w-100 add-to-cart rounded-pill"
                                            data-id="{{ $item->id }}" data-name="{{ $item->name }}"
                                            data-price="{{ $item->price }}" onclick="event.stopPropagation()">
                                            <i class="fas fa-cart-plus me-2"></i>เพิ่มลงตะกร้า
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-5 custom-pagination" data-aos="fade-up">
                        {{ $menuItems->links('pagination::bootstrap-5') }}
                    </div>
                @else
                    <div class="text-center py-5" data-aos="fade-up">
                        <div class="mb-3">
                            <i class="fas fa-search-minus" style="font-size: 5rem; color: #e0e0e0;"></i>
                        </div>
                        <h3 class="mt-4 fw-bold text-muted">ไม่พบเมนูที่ค้นหา</h3>
                        <p class="text-muted">ลองค้นหาด้วยคำอื่นหรือเลือกหมวดหมู่ต่างๆ</p>
                        <button class="btn btn-primary rounded-pill px-4" onclick="resetFilters()">
                            ดูเมนูทั้งหมด
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function filterCategory(categoryId) {
            const url = new URL(window.location);
            if (categoryId) {
                url.searchParams.set('category', categoryId);
                url.searchParams.delete('page');
            } else {
                url.searchParams.delete('category');
                url.searchParams.delete('page');
            }
            window.location = url;
        }

        function toggleFilter(filterName) {
            const url = new URL(window.location);
            if (url.searchParams.has(filterName)) {
                url.searchParams.delete(filterName);
            } else {
                url.searchParams.set(filterName, '1');
            }
            url.searchParams.delete('page');
            window.location = url;
        }

        function resetFilters() {
            window.location = '{{ route('menu.index') }}';
        }

        function showMenuDetail(itemId) {
            console.log('Show detail for item:', itemId);
        }

        $(document).ready(function() {
            // Add to cart functionality
            $('.add-to-cart').click(function(e) {
                e.preventDefault();
                e.stopPropagation();

                const itemId = $(this).data('id');
                const itemName = $(this).data('name');
                const itemPrice = $(this).data('price');

                const button = $(this);
                const originalHtml = button.html();

                button.prop('disabled', true);
                button.html('<i class="fas fa-spinner fa-spin me-2"></i>กำลังเพิ่ม...');

                $.ajax({
                    url: '{{ route('cart.add') }}',
                    method: 'POST',
                    data: {
                        menu_item_id: itemId,
                        quantity: 1,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            const cartBadge = $('#cartCount');
                            cartBadge.text(response.cartCount);
                            cartBadge.addClass('animate__animated animate__bounceIn');
                            setTimeout(() => cartBadge.removeClass(
                                'animate__animated animate__bounceIn'), 1000);

                            Swal.fire({
                                icon: 'success',
                                title: 'เพิ่มลงตะกร้าแล้ว!',
                                text: itemName + ' ราคา ฿' + itemPrice,
                                showConfirmButton: false,
                                timer: 1500,
                                toast: true,
                                position: 'top-end',
                                background: '#fff',
                                iconColor: 'var(--primary-color)'
                            });
                        }
                        button.prop('disabled', false);
                        button.html(originalHtml);
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'เกิดข้อผิดพลาด',
                            text: 'ไม่สามารถเพิ่มสินค้าได้ กรุณาลองใหม่',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 2000
                        });
                        button.prop('disabled', false);
                        button.html(originalHtml);
                    }
                });
            });
        });
    </script>
@endsection
