@extends('layouts.app')

@section('title', 'เกี่ยวกับเรา - Korean Restaurant')

@section('styles')
    <style>
        .about-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            padding: 5rem 0;
            color: white;
            text-align: center;
        }

        .story-section {
            padding: 5rem 0;
        }

        /* --- ส่วนที่แก้ไข: กรอบรูปภาพ --- */
        .story-image {
            position: relative;
            /* เพื่อให้จัดตำแหน่งไอคอนได้ */
            width: 100%;
            height: 400px;
            /* กำหนดความสูงคงที่ */
            background: linear-gradient(135deg, #ff6b6b 0%, #c62828 100%);
            border-radius: 20px;
            overflow: hidden;
            /* ตัดส่วนเกินของรูปออกให้โค้งตามกรอบ */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            /* เพิ่มเงาให้ดูมีมิติ */
        }

        /* สั่งให้รูปขยายเต็มกรอบแบบไม่เบี้ยว */
        .story-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* หัวใจสำคัญ: crop รูปให้เต็มพื้นที่อัตโนมัติ */
            object-position: center;
        }

        /* จัดไอคอนช้อนส้อมให้ลอยอยู่ตรงกลาง */
        .story-image .fa-utensils {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 5rem;
            color: white;
            z-index: 2;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            /* ใส่เงาให้ไอคอนเด่นขึ้น */
            opacity: 0.9;
        }

        /* -------------------------------- */

        .value-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            height: 100%;
        }

        .value-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }

        .value-icon {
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

        .team-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 5rem 0;
        }

        .team-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .team-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }

        .team-image {
            width: 100%;
            height: 300px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 6rem;
            color: white;
        }

        .stats-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 4rem 0;
            margin: 5rem 0;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1.2rem;
            opacity: 0.9;
        }
    </style>
@endsection

@section('content')
    <div class="about-header">
        <div class="container">
            <h1 class="display-3 fw-bold mb-3" data-aos="fade-up">เกี่ยวกับเรา</h1>
            <p class="lead mb-0" data-aos="fade-up" data-aos-delay="100">
                เรื่องราวของร้านอาหารเกาหลีต้นตำรับ
            </p>
        </div>
    </div>

    <section class="story-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                    <div class="story-image">
                        <img src='https://i.postimg.cc/3knKTvV0/sundubu-jjigae.png' border='0' alt='sundubu-jjigae'>
                        <i class="fas fa-utensils"></i>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <h2 class="display-5 fw-bold mb-4">우리의 이야기</h2>
                    <p class="lead mb-4">
                        이 한국 음식점은 정통 한국 요리에 대한 사랑과 한국의 진정한 맛을 태국에 전하고 싶다는 열정에서 시작되었습니다.
                    </p>
                    <p class="mb-4">
                        저희는 10년 이상의 한국 요리 경력을 바탕으로 한국에서 직수입한 최고급 식재료를 사용하며, 정통 레시피를 전수하는 전문 한국인 셰프들이 여러분을 기다립니다.
                    </p>
                    <p class="mb-0">
                        저희는 따뜻하고 친근한 분위기 속에서 모든 분들께 한국 음식의 진정한 맛과 문화를 선사하기 위해 최선을 다하고 있습니다.
                    </p>
                </div>
                <p>
                <p>
                <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                    <div class="story-image">
                        <img src='https://i.postimg.cc/ygV64TY3/samgyeopsal.png' border='0' alt='samgyeopsal'>
                        <i class="fas fa-utensils"></i>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <h2 class="display-5 fw-bold mb-4">เรื่องราวของเรา</h2>
                    <p class="lead mb-4">
                        Han-Sang (ฮันซัง - 한상) Restaurant เริ่มต้นจากความรักในอาหารเกาหลีต้นตำรับ
                        และความตั้งใจที่จะนำเสนอรสชาติแท้ๆ ของเกาหลีมาสู่ประเทศไทย
                    </p>
                    <p class="mb-4">
                        ด้วยประสบการณ์กว่า 10 ปีในการทำอาหารเกาหลี เราใช้วัตถุดิบคุณภาพสูง
                        นำเข้าจากเกาหลีโดยตรง และมีเชฟชาวเกาหลีผู้เชี่ยวชาญคอยถ่ายทอดสูตรอาหารต้นตำรับ
                    </p>
                    <p class="mb-0">
                        เรามุ่งมั่นที่จะให้ทุกคนได้สัมผัสกับความอร่อยและวัฒนธรรมอาหารเกาหลีที่แท้จริง
                        ในบรรยากาศที่อบอุ่นและเป็นกันเอง
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 mb-4 mb-md-0" data-aos="fade-up" data-aos-delay="0">
                    <div class="stat-item">
                        <div class="stat-number">10+</div>
                        <div class="stat-label">ปีของประสบการณ์</div>
                    </div>
                </div>
                <div class="col-md-3 mb-4 mb-md-0" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-item">
                        <div class="stat-number">50+</div>
                        <div class="stat-label">เมนูอาหาร</div>
                    </div>
                </div>
                <div class="col-md-3 mb-4 mb-md-0" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-item">
                        <div class="stat-number">1000+</div>
                        <div class="stat-label">ลูกค้าประจำ</div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-item">
                        <div class="stat-number">4.8★</div>
                        <div class="stat-label">คะแนนรีวิว</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="display-5 fw-bold mb-3">คุณค่าของเรา</h2>
                <p class="lead text-muted">สิ่งที่เราให้ความสำคัญมากที่สุด</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="0">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h4 class="fw-bold mb-3">คุณภาพ</h4>
                        <p class="text-muted mb-0">
                            ใช้วัตถุดิบคุณภาพสูงและสูตรต้นตำรับจากเกาหลี
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h4 class="fw-bold mb-3">ใส่ใจ</h4>
                        <p class="text-muted mb-0">
                            ทุกจานอาหารถูกปรุงด้วยความใส่ใจและรักในศิลปะการทำอาหาร
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4 class="fw-bold mb-3">บริการ</h4>
                        <p class="text-muted mb-0">
                            พนักงานที่เป็นมิตรและพร้อมให้บริการด้วยรอยยิ้ม
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <h4 class="fw-bold mb-3">สะอาด</h4>
                        <p class="text-muted mb-0">
                            ความสะอาดและความปลอดภัยของอาหารเป็นสิ่งสำคัญอันดับแรก
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="team-section">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="display-5 fw-bold mb-3">ทีมงานของเรา</h2>
                <p class="lead text-muted">บุคคลสำคัญเบื้องหลังความอร่อย</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="0">
                    <div class="team-card">
                        <div class="team-image">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="p-4">
                            <h4 class="fw-bold mb-2">คิม จุง ฮุน</h4>
                            <p class="text-primary mb-3">เจ้าของและหัวหน้าเชฟ</p>
                            <p class="text-muted mb-0">
                                ประสบการณ์ 15 ปีจากเกาหลี ผู้นำสูตรอาหารต้นตำรับมาสู่ร้าน
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="team-card">
                        <div class="team-image" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="p-4">
                            <h4 class="fw-bold mb-2">ลี มิน โฮ</h4>
                            <p class="text-primary mb-3">รองหัวหน้าเชฟ</p>
                            <p class="text-muted mb-0">
                                เชี่ยวชาญในอาหารบาร์บีคิวและสตูว์เกาหลี
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="team-card">
                        <div class="team-image" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="p-4">
                            <h4 class="fw-bold mb-2">ธนธร ขวัญช่วย</h4>
                            <p class="text-primary mb-3">ผู้จัดการร้าน</p>
                            <p class="text-muted mb-0">
                                ดูแลการบริการและความพึงพอใจของลูกค้าทุกท่าน
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="text-center" data-aos="zoom-in">
                <h2 class="display-5 fw-bold mb-4">มาเยี่ยมชมเราสิ!</h2>
                <p class="lead text-muted mb-4">
                    พร้อมต้อนรับคุณด้วยอาหารอร่อยและบรรยากาศอบอุ่น
                </p>
                <a href="{{ route('menu.index') }}" class="btn btn-primary btn-lg me-2">
                    <i class="fas fa-utensils me-2"></i>ดูเมนูอาหาร
                </a>
                <a href="{{ route('contact') }}" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-map-marker-alt me-2"></i>ดูแผนที่
                </a>
            </div>
        </div>
    </section>
@endsection
