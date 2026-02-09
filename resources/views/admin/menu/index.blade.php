@extends('layouts.admin')

@section('title', 'จัดการเมนูอาหาร - Admin Panel')

@section('styles')
    <style>
        .menu-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(0, 0, 0, 0.05);
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-color: var(--primary-color);
        }

        .menu-img-wrapper {
            position: relative;
            height: 200px;
            overflow: hidden;
            background: #f8f9fa;
        }

        .menu-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .menu-card:hover .menu-img {
            transform: scale(1.1);
        }

        .menu-actions {
            position: absolute;
            top: 10px;
            right: 10px;
            display: flex;
            gap: 8px;
            opacity: 0;
            transform: translateY(-10px);
            transition: all 0.3s;
            z-index: 10;
        }

        .menu-card:hover .menu-actions {
            opacity: 1;
            transform: translateY(0);
        }

        .btn-action-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            color: #555;
            transition: 0.2s;
            border: none;
            cursor: pointer;
        }

        .btn-action-circle:hover {
            background: var(--primary-color);
            color: white;
            transform: scale(1.1);
        }

        .category-divider {
            display: flex;
            align-items: center;
            margin: 2.5rem 0 1.5rem;
        }

        .category-title {
            font-size: 1.6rem;
            font-weight: 800;
            color: #2d3436;
            margin-right: 1rem;
            position: relative;
            padding-left: 15px;
        }

        .category-title::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 6px;
            height: 80%;
            background: var(--primary-color);
            border-radius: 4px;
        }

        .category-line {
            flex-grow: 1;
            height: 2px;
            background: #f1f2f6;
            border-radius: 2px;
        }

        /* --- แก้ไข: ปรับสีราคาให้มองเห็นชัดเจน --- */
        .price-badge {
            background-color: #ffebee;
            /* พื้นหลังสีแดงจางๆ */
            color: #c62828;
            /* ตัวหนังสือสีแดงเข้ม */
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: 800;
            font-size: 1.1rem;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .status-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            color: white;
            z-index: 10;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .status-available {
            background-color: #2ecc71;
        }

        .status-unavailable {
            background-color: #e74c3c;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold mb-1 text-dark">จัดการเมนูอาหาร</h2>
                <p class="text-muted mb-0">รายการอาหารทั้งหมดแยกตามหมวดหมู่</p>
            </div>
            <a href="{{ route('admin.menu.create') }}"
                class="btn btn-primary px-4 py-2 rounded-pill fw-bold shadow-sm d-flex align-items-center">
                <i class="fas fa-plus me-2"></i>เพิ่มเมนูใหม่
            </a>
        </div>

        @forelse($categories as $category)
            @if ($category->menuItems && $category->menuItems->count() > 0)
                <div class="category-section" data-aos="fade-up">
                    <div class="category-divider">
                        <h3 class="category-title">{{ $category->name }}</h3>
                        <div class="category-line"></div>
                        <span class="badge bg-white text-secondary border ms-3 shadow-sm px-3 py-2 rounded-pill">
                            {{ $category->menuItems->count() }} รายการ
                        </span>
                    </div>

                    <div class="row g-4">
                        @foreach ($category->menuItems as $menu)
                            <div class="col-md-6 col-lg-4 col-xl-3">
                                <div class="menu-card">
                                    <div class="menu-img-wrapper">
                                        @if ($menu->is_available)
                                            <span class="status-badge status-available">
                                                <i class="fas fa-check-circle me-1"></i>พร้อมขาย
                                            </span>
                                        @else
                                            <span class="status-badge status-unavailable">
                                                <i class="fas fa-times-circle me-1"></i>หมด
                                            </span>
                                        @endif

                                        @if ($menu->image)
                                            <img src="{{ asset('storage/' . $menu->image) }}" class="menu-img"
                                                alt="{{ $menu->name }}">
                                        @else
                                            <div
                                                class="d-flex align-items-center justify-content-center h-100 bg-light text-muted">
                                                <i class="fas fa-utensils fa-3x opacity-25"></i>
                                            </div>
                                        @endif

                                        <div class="menu-actions">
                                            <a href="{{ route('admin.menu.edit', $menu->id) }}"
                                                class="btn-action-circle text-primary" title="แก้ไข">
                                                <i class="fas fa-pen"></i>
                                            </a>
                                            <button type="button" onclick="deleteMenu({{ $menu->id }})"
                                                class="btn-action-circle text-danger" title="ลบ">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="p-4 flex-grow-1 d-flex flex-column">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h5 class="fw-bold text-dark mb-0 text-truncate" title="{{ $menu->name }}">
                                                {{ $menu->name }}
                                            </h5>
                                        </div>

                                        <div class="mb-3 d-flex flex-wrap gap-1">
                                            @if ($menu->is_popular)
                                                <span class="badge bg-warning text-dark border border-warning bg-opacity-25"
                                                    style="font-size: 0.7rem;"><i
                                                        class="fas fa-star me-1 text-warning"></i>แนะนำ</span>
                                            @endif
                                            @if ($menu->is_spicy)
                                                <span
                                                    class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25"
                                                    style="font-size: 0.7rem;"><i
                                                        class="fas fa-pepper-hot me-1"></i>เผ็ด</span>
                                            @endif
                                            @if ($menu->is_vegetarian)
                                                <span
                                                    class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25"
                                                    style="font-size: 0.7rem;"><i class="fas fa-leaf me-1"></i>เจ</span>
                                            @endif
                                        </div>

                                        <p class="text-muted small mb-4 flex-grow-1"
                                            style="font-size: 0.85rem; line-height: 1.6; color: #636e72;">
                                            {{ Str::limit($menu->description, 60) }}
                                        </p>

                                        <div
                                            class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top border-light">
                                            <span class="price-badge">฿{{ number_format($menu->price, 0) }}</span>

                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox"
                                                    style="cursor: pointer; width: 2.5em; height: 1.25em;"
                                                    {{ $menu->is_available ? 'checked' : '' }}
                                                    onchange="toggleStatus({{ $menu->id }}, this.checked)">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @empty
            <div class="text-center py-5 mt-5">
                <div class="bg-white p-5 rounded-4 shadow-sm d-inline-block border border-light">
                    <i class="fas fa-folder-open fa-4x text-muted mb-3 opacity-50"></i>
                    <h4 class="text-muted fw-bold">ยังไม่มีข้อมูลเมนู</h4>
                    <p class="text-secondary mb-4">เริ่มต้นด้วยการเพิ่มเมนูอาหารเมนูแรกของคุณ</p>
                    <a href="{{ route('admin.menu.create') }}" class="btn btn-outline-primary px-4 py-2 rounded-pill">
                        <i class="fas fa-plus me-2"></i>เริ่มสร้างเมนูแรก
                    </a>
                </div>
            </div>
        @endforelse
    </div>
@endsection

@section('scripts')
    <script>
        function deleteMenu(id) {
            Swal.fire({
                title: 'ยืนยันการลบ?',
                text: "คุณต้องการลบเมนูนี้ใช่หรือไม่ การกระทำนี้ไม่สามารถย้อนกลับได้",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#c62828',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-trash me-2"></i>ลบเลย',
                cancelButtonText: 'ยกเลิก',
                reverseButtons: true,
                focusCancel: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/admin/menu/' + id,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'ลบสำเร็จ!',
                                text: 'เมนูถูกลบเรียบร้อยแล้ว',
                                showConfirmButton: false,
                                timer: 1500
                            }).then(() => location.reload());
                        },
                        error: function() {
                            Swal.fire('เกิดข้อผิดพลาด', 'ไม่สามารถลบข้อมูลได้ กรุณาลองใหม่อีกครั้ง',
                                'error');
                        }
                    });
                }
            })
        }

        function toggleStatus(id, checked) {
            console.log('Toggle status for menu ID: ' + id + ' Status: ' + checked);
            // เพิ่ม Logic Ajax ที่นี่ถ้าต้องการ
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });
            Toast.fire({
                icon: 'success',
                title: checked ? 'เปิดขายเมนูแล้ว' : 'ปิดการขายเมนูแล้ว'
            });
        }
    </script>
@endsection
