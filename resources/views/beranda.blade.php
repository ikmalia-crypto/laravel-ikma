<body>
    @include('layouts.header')
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background-color: #0a0a0a;
            color: #ffffff;
            overflow-x: hidden;
        }

        .hero-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            background: #0a0a0a;
        }

        /* Animated background dots */
        .hero-container::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(circle, rgba(255,255,255,0.05) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: moveBackground 20s linear infinite;
        }

        @keyframes moveBackground {
            0% {
                background-position: 0 0;
            }
            100% {
                background-position: 50px 50px;
            }
        }

        .content-wrapper {
            max-width: 800px;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .greeting {
            font-size: 1.2rem;
            color: #888;
            margin-bottom: 20px;
            letter-spacing: 2px;
            text-transform: uppercase;
            animation: fadeIn 1s ease-out;
        }

        .main-title {
            font-size: 5rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 30px;
            background: linear-gradient(135deg, #ffffff 0%, #888888 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: fadeInUp 1s ease-out 0.3s both;
        }

        .subtitle {
            font-size: 1.5rem;
            color: #666;
            margin-bottom: 50px;
            line-height: 1.8;
            animation: fadeInUp 1s ease-out 0.6s both;
        }

        .cta-container {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
            animation: fadeInUp 1s ease-out 0.9s both;
        }

        .btn {
            padding: 16px 40px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            display: inline-block;
            border: 2px solid transparent;
        }

        .btn-primary {
            background: #ffffff;
            color: #0a0a0a;
            border-color: #ffffff;
        }

        .btn-primary:hover {
            background: transparent;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 10px 40px rgba(255, 255, 255, 0.2);
        }

        .btn-secondary {
            background: transparent;
            color: #ffffff;
            border-color: #444;
        }

        .btn-secondary:hover {
            border-color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 10px 40px rgba(255, 255, 255, 0.1);
        }

        /* Scroll indicator */
        .scroll-indicator {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            animation: bounce 2s infinite;
        }

        .scroll-indicator span {
            display: block;
            width: 30px;
            height: 50px;
            border: 2px solid #444;
            border-radius: 25px;
            position: relative;
        }

        .scroll-indicator span::before {
            content: '';
            position: absolute;
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            width: 6px;
            height: 6px;
            background: #888;
            border-radius: 50%;
            animation: scroll 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateX(-50%) translateY(0);
            }
            40% {
                transform: translateX(-50%) translateY(-10px);
            }
            60% {
                transform: translateX(-50%) translateY(-5px);
            }
        }

        @keyframes scroll {
            0% {
                opacity: 1;
                top: 10px;
            }
            100% {
                opacity: 0;
                top: 30px;
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Features section */
        .features-section {
            background: #0a0a0a;
            padding: 100px 20px;
            border-top: 1px solid #1a1a1a;
        }

        .features-wrapper {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 80px;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 20px;
        }

        .section-description {
            font-size: 1.2rem;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
        }

        .feature-item {
            padding: 40px;
            background: #111;
            border: 1px solid #1a1a1a;
            border-radius: 12px;
            transition: all 0.3s ease;
            text-align: center;
        }

        .feature-item:hover {
            border-color: #333;
            transform: translateY(-5px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            filter: grayscale(100%);
            transition: filter 0.3s ease;
        }

        .feature-item:hover .feature-icon {
            filter: grayscale(0%);
        }

        .feature-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 15px;
        }

        .feature-description {
            font-size: 1rem;
            color: #888;
            line-height: 1.6;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-title {
                font-size: 3rem;
            }

            .subtitle {
                font-size: 1.2rem;
            }

            .greeting {
                font-size: 1rem;
            }

            .cta-container {
                flex-direction: column;
                align-items: stretch;
            }

            .btn {
                width: 100%;
            }

            .section-title {
                font-size: 2rem;
            }
        }
    </style>

    <!-- Hero Section -->
    <div class="hero-container">
        <div class="content-wrapper">
            <div class="greeting">Halo, Selamat Datang</div>
            <h1 class="main-title">Fatikha Ikmalia</h1>
            <p class="subtitle">
                Terima kasih sudah mengunjungi digital portofolio saya.<br>
                Jelajahi untuk mengetahui lebih lanjut tentang saya.
            </p>
            <div class="cta-container">
                <a href="/datadiri" class="btn btn-primary">Lihat Profil</a>
                <a href="/kontak" class="btn btn-secondary">Hubungi Saya</a>
            </div>
        </div>
        <div class="scroll-indicator">
            <span></span>
        </div>
    </div>

    <!-- Features Section -->
    <div class="features-section">
        <div class="features-wrapper">
            <div class="section-header">
                <h2 class="section-title">Jelajahi Portofolio</h2>
                <p class="section-description">
                    Temukan informasi lengkap tentang perjalanan dan pengalaman saya
                </p>
            </div>
            
            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-icon">👤</div>
                    <h3 class="feature-title">Data Diri</h3>
                    <p class="feature-description">
                        Kenali lebih dekat profil dan latar belakang pendidikan saya
                    </p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">🎯</div>
                    <h3 class="feature-title">Aktivitas</h3>
                    <p class="feature-description">
                        Lihat berbagai kegiatan dan proyek yang telah saya jalani
                    </p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">📬</div>
                    <h3 class="feature-title">Kontak</h3>
                    <p class="feature-description">
                        Hubungi saya untuk kolaborasi atau sekadar berdiskusi
                    </p>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.footer')
</body>