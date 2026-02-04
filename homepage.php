
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>株式会社Jecコンサルティング | 未来をデザインするコンサルティング</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;700&family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        :root {
            --primary-color: #0a192f;
            --accent-color: #00d4ff;
            --text-light: #e6f1ff;
        }

        body {
            font-family: 'Noto Sans JP', sans-serif;
            color: #333;
            line-height: 1.8;
            overflow-x: hidden;
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            background: linear-gradient(135deg, rgba(10,25,47,0.9) 0%, rgba(16,44,84,0.8) 100%), 
                        url('https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            color: white;
            padding-top: 80px;
        }

        .hero h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 3.5rem;
            font-weight: 700;
            letter-spacing: 2px;
            animation: fadeInUp 1s ease forwards;
        }

        /* Navbar Custom */
        .navbar {
            background-color: rgba(10, 25, 47, 0.95) !important;
            backdrop-filter: blur(10px);
            transition: all 0.3s;
        }

        /* Glassmorphism Cards */
        .service-card {
            border: none;
            border-radius: 15px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: #fff;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .icon-box {
            width: 60px;
            height: 60px;
            background: var(--primary-color);
            color: var(--accent-color);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        /* Section Styling */
        .section-padding {
            padding: 100px 0;
        }

        .section-title {
            position: relative;
            margin-bottom: 60px;
            font-weight: 700;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--accent-color);
        }

        /* Contact Form */
        #contact {
            background-color: #f8f9fa;
        }

        .btn-submit {
            background: var(--primary-color);
            color: white;
            padding: 12px 40px;
            border-radius: 50px;
            border: none;
            transition: 0.3s;
        }

        .btn-submit:hover {
            background: var(--accent-color);
            color: var(--primary-color);
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .hero h1 { font-size: 2.2rem; }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Jec Consulting</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-content="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <p class="text-uppercase tracking-widest mb-3" style="color: var(--accent-color); letter-spacing: 3px;">Empowering Your Vision</p>
                    <h1>戦略のその先へ。<br>ビジネスを加速させる。</h1>
                    <p class="lead mb-5 mt-3">株式会社Jecコンサルティングは、最新のテクノロジーと深い洞察に基づき、貴社の持続的な成長を支援します。</p>
                    <a href="#contact" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill">お問い合わせ</a>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="section-padding container">
        <div class="row align-items: center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80" alt="Team" class="img-fluid rounded-4 shadow">
            </div>
            <div class="col-lg-6 ps-lg-5">
                <h2 class="section-title">私たちについて</h2>
                <p>Jecコンサルティングは、企業のデジタル変革（DX）と経営戦略の最適化を専門とするプロフェッショナル集団です。私たちは、単なる助言に留まらず、実行フェーズまで共に歩むパートナーシップを大切にしています。</p>
                <p>変化の激しい現代において、確かなデータとクリエイティブな発想を掛け合わせ、新しい価値を創造します。</p>
            </div>
        </div>
    </section>

    <section id="services" class="section-padding" style="background-color: #f0f2f5;">
        <div class="container">
            <h2 class="section-title">サービス内容</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card service-card h-100 p-4">
                        <div class="icon-box"><i data-lucide="trending-up"></i></div>
                        <h4>経営戦略策定</h4>
                        <p class="text-muted">市場分析に基づいた勝てるシナリオを構築し、中長期的な成長をサポートします。</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card service-card h-100 p-4">
                        <div class="icon-box"><i data-lucide="cpu"></i></div>
                        <h4>DX推進支援</h4>
                        <p class="text-muted">最新ITツールの導入から組織文化の変革まで、デジタルの力を最大限に引き出します。</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card service-card h-100 p-4">
                        <div class="icon-box"><i data-lucide="users"></i></div>
                        <h4>人材育成・研修</h4>
                        <p class="text-muted">次世代のリーダーを育成するための、実践的なワークショップと教育プログラムを提供します。</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="section-padding">
        <div class="container">
            <div class="row justify-content: center">
                <div class="col-lg-8">
                    <div class="text-center mb-5">
                        <h2 class="fw-bold">お問い合わせ</h2>
                        <p>プロジェクトのご相談、お見積りなどお気軽にお問い合わせください。</p>
                    </div>
                    <form class="bg-white p-5 rounded-4 shadow-sm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">お名前</label>
                                <input type="text" class="form-control" placeholder="姓名" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">メールアドレス</label>
                                <input type="email" class="form-control" placeholder="example@jec.com" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">件名</label>
                            <select class="form-select">
                                <option>コンサルティング依頼</option>
                                <option>採用について</option>
                                <option>その他</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">メッセージ内容</label>
                            <textarea class="form-control" rows="5" placeholder="こちらにご記入ください"></textarea>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-submit btn-lg">送信する</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-5 bg-dark text-white text-center">
        <div class="container">
            <p class="mb-2">株式会社Jecコンサルティング</p>
            <p class="small text-muted mb-0">&copy; 2026 Jec Consulting Inc. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Lucideアイコンの初期化
        lucide.createIcons();

        // スクロール時にナビゲーションバーの色を変更
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                document.querySelector('.navbar').style.padding = '10px 0';
            } else {
                document.querySelector('.navbar').style.padding = '20px 0';
            }
        });
    </script>
</body>
</html>
