@extends('layouts.app')

@section('title', 'ติดต่อเรา - Korean Restaurant')

@section('styles')
    <style>
        .contact-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            padding: 5rem 0;
            color: white;
            text-align: center;
        }

        .contact-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            height: 100%;
            transition: all 0.3s ease;
        }

        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }

        .contact-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            margin: 0 auto 1.5rem;
        }

        .form-card {
            background: white;
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .form-control,
        .form-select {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 0.8rem 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(198, 40, 40, 0.25);
        }

        /* --- ส่วนที่แก้ไข CSS --- */
        .map-container {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            height: 400px;
            background-color: #eee;
            /* ลบ flex, align-items, justify-content ออกเพื่อให้ Map เต็มกรอบ */
            display: block;
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: 0;
        }

        /* --------------------- */

        .opening-hours {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 15px;
            padding: 2rem;
        }

        .hours-row {
            display: flex;
            justify-content: space-between;
            padding: 1rem 0;
            border-bottom: 1px solid #dee2e6;
        }

        .hours-row:last-child {
            border-bottom: none;
        }

        .social-links-large {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .social-link {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            transform: translateY(-5px) scale(1.1);
        }

        .social-facebook {
            background: linear-gradient(135deg, #1877f2 0%, #0d65d9 100%);
        }

        .social-instagram {
            background: linear-gradient(135deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
        }

        .social-line {
            background: linear-gradient(135deg, #00b900 0%, #00a000 100%);
        }

        .social-tiktok {
            background: linear-gradient(135deg, #000000 0%, #2d2d2d 100%);
        }
    </style>
@endsection

@section('content')
    <div class="contact-header">
        <div class="container">
            <h1 class="display-3 fw-bold mb-3" data-aos="fade-up">ติดต่อเรา</h1>
            <p class="lead mb-0" data-aos="fade-up" data-aos-delay="100">
                เรายินดีรับฟังความคิดเห็นและข้อเสนอแนะจากคุณ
            </p>
        </div>
    </div>

    <section class="py-5">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="0">
                    <div class="contact-card text-center">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h5 class="fw-bold mb-3">ที่อยู่</h5>
                        <p class="text-muted mb-0">
                            หมู่บ้านในสวน(บ้านโครงการใหม่) เลขที่ 95<br>
                            ม.3 ต.พุนพิน อ.พุนพิน<br>
                            จ.สุราษฎร์ธานี 84130
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="contact-card text-center">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <h5 class="fw-bold mb-3">โทรศัพท์</h5>
                        <p class="text-muted mb-2">
                            <strong>Tel:</strong> 082-123-4348<br>
                            <strong>Mobile:</strong> 082-123-4348
                        </p>
                        <a href="tel:021234567" class="btn btn-sm btn-outline-primary mt-2">
                            <i class="fas fa-phone me-1"></i>โทรเลย
                        </a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="contact-card text-center">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h5 class="fw-bold mb-3">อีเมล</h5>
                        <p class="text-muted mb-2">
                            wednesday.officialx@gmail.com<br>
                            thanatorn4348@gmail.com
                        </p>
                        <a href="mailto:info@koreanrestaurant.com" class="btn btn-sm btn-outline-primary mt-2">
                            <i class="fas fa-envelope me-1"></i>ส่งอีเมล
                        </a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="contact-card text-center">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h5 class="fw-bold mb-3">เวลาทำการ</h5>
                        <p class="text-muted mb-0">
                            <strong>จันทร์ - อาทิตย์</strong><br>
                            11:00 - 22:00 น.<br>
                            <span class="badge bg-success mt-2">เปิดทุกวัน</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6" data-aos="fade-right">
                    <h3 class="fw-bold mb-4">แผนที่</h3>

                    <div class="map-container">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63409.80589886478!2d99.20015569477028!3d9.11181816654274!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x305406f0e4b41ddb%3A0x30223bc2c382220!2sPhunphin%20District%2C%20Surat%20Thani!5e0!3m2!1sen!2sth!4v1705000000000!5m2!1sen!2sth"
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                    <div class="opening-hours mt-4">
                        <h5 class="fw-bold mb-3">
                            <i class="fas fa-clock me-2 text-primary"></i>เวลาเปิด-ปิด
                        </h5>
                        <div class="hours-row">
                            <strong>จันทร์ - ศุกร์</strong>
                            <span>11:00 - 22:00 น.</span>
                        </div>
                        <div class="hours-row">
                            <strong>เสาร์ - อาทิตย์</strong>
                            <span>11:00 - 23:00 น.</span>
                        </div>
                        <div class="hours-row">
                            <strong>วันหยุดนักขัตฤกษ์</strong>
                            <span>11:00 - 22:00 น.</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-left">
                    <div class="form-card">
                        <h3 class="fw-bold mb-4">ส่งข้อความถึงเรา</h3>

                        <form id="contactForm">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">ชื่อ-นามสกุล <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" placeholder="กรอกชื่อ-นามสกุล" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">เบอร์โทรศัพท์ <span
                                            class="text-danger">*</span></label>
                                    <input type="tel" class="form-control" placeholder="0xx-xxx-xxxx" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold">อีเมล <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" placeholder="example@email.com" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold">หัวข้อ <span class="text-danger">*</span></label>
                                    <select class="form-select" required>
                                        <option value="">เลือกหัวข้อ</option>
                                        <option value="general">สอบถามทั่วไป</option>
                                        <option value="reservation">จองโต๊ะ</option>
                                        <option value="feedback">แสดงความคิดเห็น</option>
                                        <option value="complaint">ร้องเรียน</option>
                                        <option value="other">อื่นๆ</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold">ข้อความ <span class="text-danger">*</span></label>
                                    <textarea class="form-control" rows="5" placeholder="กรอกข้อความของคุณ..." required></textarea>
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        <i class="fas fa-paper-plane me-2"></i>ส่งข้อความ
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="text-center" data-aos="zoom-in">
                <h3 class="fw-bold mb-4">ติดตามเราได้ที่</h3>
                <div class="social-links-large">
                    <a href="https://www.facebook.com/thanatorn.kwanchuay.2025" class="social-link social-facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://www.instagram.com/seongmnn_/" class="social-link social-instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="social-link social-line">
                        <i class="fab fa-line"></i>
                    </a>
                    <a href="#" class="social-link social-tiktok">
                        <i class="fab fa-tiktok"></i>
                    </a>
                </div>
                <p class="text-muted mt-4 mb-0">
                    ติดตามข่าวสารและโปรโมชั่นพิเศษได้ทาง Social Media
                </p>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h3 class="fw-bold mb-3">คำถามที่พบบ่อย</h3>
                <p class="text-muted">คำตอบสำหรับคำถามที่ลูกค้าถามบ่อยๆ</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item" data-aos="fade-up" data-aos-delay="0">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq1">
                                    <i class="fas fa-question-circle me-2 text-primary"></i>
                                    ร้านเปิด-ปิดกี่โมง?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    เราเปิดให้บริการทุกวัน เวลา 11:00 - 22:00 น. (วันเสาร์-อาทิตย์ ถึง 23:00 น.)
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item" data-aos="fade-up" data-aos-delay="100">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq2">
                                    <i class="fas fa-question-circle me-2 text-primary"></i>
                                    สามารถจองโต๊ะล่วงหน้าได้ไหม?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    ได้ครับ สามารถโทรจองโต๊ะล่วงหน้าได้ที่ 082-123-4348 หรือ Fabebook:
                                    @thanatorn.kwanchuay.2025
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item" data-aos="fade-up" data-aos-delay="200">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq3">
                                    <i class="fas fa-question-circle me-2 text-primary"></i>
                                    มีบริการจัดส่งหรือไม่?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    มีครับ เราให้บริการจัดส่งในรัศมี 5 กม. ค่าจัดส่ง 50 บาท (ฟรีสำหรับยอดซื้อ 500 บาทขึ้นไป)
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item" data-aos="fade-up" data-aos-delay="300">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq4">
                                    <i class="fas fa-question-circle me-2 text-primary"></i>
                                    มีที่จอดรถไหม?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    มีครับ มีลานจอดรถฟรีให้ลูกค้าได้ถึง 20 คัน
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item" data-aos="fade-up" data-aos-delay="400">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq5">
                                    <i class="fas fa-question-circle me-2 text-primary"></i>
                                    รับชำระเงินแบบไหนบ้าง?
                                </button>
                            </h2>
                            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    รับชำระได้ทุกรูปแบบ: เงินสด, บัตรเครดิต/เดบิต, โอนเงิน, พร้อมเพย์
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        $('#contactForm').submit(function(e) {
            e.preventDefault();

            Swal.fire({
                icon: 'success',
                title: 'ส่งข้อความสำเร็จ!',
                text: 'เราจะติดต่อกลับโดยเร็วที่สุด',
                confirmButtonText: 'ตกลง'
            }).then(() => {
                this.reset();
            });
        });
    </script>
@endsection
