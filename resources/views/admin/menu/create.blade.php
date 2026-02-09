@extends('layouts.admin')

@section('title', 'เพิ่มเมนูใหม่')

@section('styles')
    <style>
        .form-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
            border: none;
            overflow: hidden;
        }

        .form-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 1.5rem 2rem;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            padding: 0.7rem 1rem;
            border: 1px solid #e0e0e0;
            background-color: #fcfcfc;
            transition: 0.3s;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: white;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(198, 40, 40, 0.1);
        }

        .image-upload-zone {
            border: 2px dashed #ddd;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: 0.3s;
            background: #fafafa;
            position: relative;
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .image-upload-zone:hover {
            border-color: var(--primary-color);
            background: #fff5f5;
        }

        .image-preview {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 13px;
            position: absolute;
            top: 0;
            left: 0;
        }

        .option-card {
            border: 1px solid #eee;
            border-radius: 12px;
            padding: 1rem;
            cursor: pointer;
            transition: 0.2s;
            height: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .option-card:hover {
            background-color: #f9f9f9;
        }

        /* Hide default checkbox */
        .option-checkbox {
            width: 1.3em;
            height: 1.3em;
            cursor: pointer;
            accent-color: var(--primary-color);
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="d-flex align-items-center mb-4">
                    <a href="{{ route('admin.menu.index') }}" class="btn btn-light rounded-circle shadow-sm me-3"
                        style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <h3 class="fw-bold mb-0">สร้างรายการอาหารใหม่</h3>
                </div>

                <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-4">
                        <div class="col-lg-4">
                            <div class="form-card p-4 h-100">
                                <h6 class="fw-bold mb-3 text-secondary">รูปภาพเมนู</h6>
                                <div class="image-upload-zone" onclick="document.getElementById('image').click()">
                                    <div id="upload-placeholder">
                                        <div class="mb-3">
                                            <i class="fas fa-cloud-upload-alt fa-3x text-muted opacity-50"></i>
                                        </div>
                                        <h6 class="fw-bold text-dark">คลิกเพื่ออัปโหลด</h6>
                                        <p class="text-muted small mb-0">JPG, PNG ขนาดไม่เกิน 2MB</p>
                                    </div>
                                    <img id="preview" class="image-preview d-none">
                                    <input type="file" name="image" id="image" class="d-none" accept="image/*"
                                        onchange="previewImage(this)">
                                </div>
                                <div class="mt-3 text-center">
                                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill"
                                        onclick="document.getElementById('image').click()">
                                        เลือกไฟล์รูปภาพ
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-8">
                            <div class="form-card">
                                <div class="form-header">
                                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>ข้อมูลเมนูอาหาร</h5>
                                </div>
                                <div class="card-body p-4">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">ชื่อเมนู (ภาษาไทย) <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="name" class="form-control" required
                                                placeholder="เช่น ข้าวยำเกาหลี">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">ชื่อเมนู (ภาษาอังกฤษ)</label>
                                            <input type="text" name="name_en" class="form-control"
                                                placeholder="e.g. Bibimbap">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">หมวดหมู่ <span class="text-danger">*</span></label>
                                            <select name="category_id" class="form-select" required>
                                                <option value="">-- เลือกหมวดหมู่ --</option>
                                                @foreach ($categories as $cat)
                                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">ราคา (บาท) <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0">฿</span>
                                                <input type="number" name="price"
                                                    class="form-control border-start-0 ps-0" required min="0"
                                                    placeholder="0.00">
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label">คำอธิบาย</label>
                                            <textarea name="description" class="form-control" rows="3" placeholder="รายละเอียดส่วนผสม หรือรสชาติ..."></textarea>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label mb-3">ตัวเลือกเพิ่มเติม</label>
                                            <div class="row g-3">
                                                <div class="col-md-3 col-6">
                                                    <label class="option-card">
                                                        <input type="checkbox" name="is_popular" class="option-checkbox">
                                                        <div>
                                                            <div class="fw-bold small">แนะนำ</div>
                                                            <div class="text-muted" style="font-size: 0.7rem;">Popular</div>
                                                        </div>
                                                    </label>
                                                </div>
                                                <div class="col-md-3 col-6">
                                                    <label class="option-card">
                                                        <input type="checkbox" name="is_spicy" class="option-checkbox">
                                                        <div>
                                                            <div class="fw-bold small">เผ็ด</div>
                                                            <div class="text-muted" style="font-size: 0.7rem;">Spicy</div>
                                                        </div>
                                                    </label>
                                                </div>
                                                <div class="col-md-3 col-6">
                                                    <label class="option-card">
                                                        <input type="checkbox" name="is_vegetarian"
                                                            class="option-checkbox">
                                                        <div>
                                                            <div class="fw-bold small">มังสวิรัติ</div>
                                                            <div class="text-muted" style="font-size: 0.7rem;">Vegetarian
                                                            </div>
                                                        </div>
                                                    </label>
                                                </div>
                                                <div class="col-md-3 col-6">
                                                    <label class="option-card bg-light border-primary">
                                                        <input type="checkbox" name="is_available"
                                                            class="option-checkbox" checked>
                                                        <div>
                                                            <div class="fw-bold small text-primary">เปิดขาย</div>
                                                            <div class="text-muted" style="font-size: 0.7rem;">Available
                                                            </div>
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                                            <a href="{{ route('admin.menu.index') }}"
                                                class="btn btn-light px-4 rounded-pill">ยกเลิก</a>
                                            <button type="submit"
                                                class="btn btn-primary px-5 rounded-pill fw-bold shadow-sm">
                                                <i class="fas fa-save me-2"></i>บันทึกเมนู
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('preview');
                    const placeholder = document.getElementById('upload-placeholder');

                    preview.src = e.target.result;
                    preview.classList.remove('d-none');
                    placeholder.classList.add('d-none');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection
