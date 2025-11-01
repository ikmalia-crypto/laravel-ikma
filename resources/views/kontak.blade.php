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

        /* Hero Section */
        .hero-container {
            min-height: 70vh;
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
            font-size: 4rem;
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
            font-size: 1.3rem;
            color: #666;
            margin-bottom: 20px;
            line-height: 1.8;
            animation: fadeInUp 1s ease-out 0.6s both;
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

        /* Contact Section */
        .contact-section {
            background: #0a0a0a;
            padding: 100px 20px;
            border-top: 1px solid #1a1a1a;
        }

        .contact-wrapper {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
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

        /* Contact Info Cards */
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            margin-bottom: 80px;
        }

        .contact-item {
            padding: 40px;
            background: #111;
            border: 1px solid #1a1a1a;
            border-radius: 12px;
            transition: all 0.3s ease;
            text-align: center;
        }

        .contact-item:hover {
            border-color: #333;
            transform: translateY(-5px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        }

        .contact-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            filter: grayscale(100%);
            transition: filter 0.3s ease;
        }

        .contact-item:hover .contact-icon {
            filter: grayscale(0%);
        }

        .contact-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 15px;
        }

        .contact-description {
            font-size: 1rem;
            color: #888;
            line-height: 1.6;
        }

        /* Form Section */
        .form-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 50px;
            background: #111;
            border: 1px solid #1a1a1a;
            border-radius: 12px;
        }

        .form-group {
            margin-bottom: 30px;
            text-align: start;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 10px;
            font-size: 1rem;
        }

        .form-control {
            width: 100%;
            padding: 15px;
            background: #0a0a0a;
            border: 1px solid #1a1a1a;
            border-radius: 8px;
            font-size: 1rem;
            color: #ffffff;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        .form-control:focus {
            outline: none;
            border-color: #444;
            background: #111;
        }

        .form-control::placeholder {
            color: #555;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }

        .btn-submit {
            width: 100%;
            padding: 16px 40px;
            font-size: 1rem;
            font-weight: 600;
            background: #ffffff;
            color: #0a0a0a;
            border: 2px solid #ffffff;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background: transparent;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 10px 40px rgba(255, 255, 255, 0.2);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-title {
                font-size: 3rem;
            }

            .subtitle {
                font-size: 1.1rem;
            }

            .greeting {
                font-size: 1rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .form-container {
                padding: 30px 20px;
            }

            .contact-section {
                padding: 60px 15px;
            }
        }
    </style>

    <!-- Hero Section -->
    <div class="hero-container">
        <div class="content-wrapper">
            <div class="greeting">Hubungi Saya</div>
            <h1 class="main-title">📬 Mari Terhubung</h1>
            <p class="subtitle">
                Saya senang mendengar dari Anda! Jangan ragu untuk menghubungi saya<br>
                untuk kolaborasi, diskusi, atau sekadar menyapa.
            </p>
        </div>
    </div>

    <!-- Contact Section -->
    <div class="contact-section">
        <div class="contact-wrapper">
            <div class="section-header">
                <h2 class="section-title">Informasi Kontak</h2>
                <p class="section-description">
                    Berikut beberapa cara untuk terhubung dengan saya
                </p>
            </div>
            
            <div class="contact-grid">
                <div class="contact-item">
                    <div class="contact-icon">📧</div>
                    <h3 class="contact-title">Email</h3>
                    <p class="contact-description">
                        fatikha@example.com<br>Respon dalam 1-2 hari kerja
                    </p>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">📱</div>
                    <h3 class="contact-title">Telepon</h3>
                    <p class="contact-description">
                        +62 812-3456-7890<br>Senin - Jumat: 09:00 - 17:00
                    </p>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">📍</div>
                    <h3 class="contact-title">Lokasi</h3>
                    <p class="contact-description">
                        Yogyakarta, Indonesia<br>Tersedia untuk kolaborasi
                    </p>
                </div>
            </div>

            <div class="section-header">
                <h2 class="section-title">Kirim Pesan</h2>
                <p class="section-description">
                    Isi formulir di bawah ini dan saya akan segera menghubungi Anda kembali
                </p>
            </div>

            <div class="form-container">
                <form action="/kontak/kirim" method="POST">
                    @csrf
                    
                    <div class="form-group">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama lengkap Anda" required>
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Alamat Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="nama@example.com" required>
                    </div>

                    <div class="form-group">
                        <label for="no_hp" class="form-label">Nomor Telepon</label>
                        <input type="text" class="form-control" id="no_hp" name="no_hp" placeholder="+62 812-3456-7890" required>
                    </div>

                    <div class="form-group">
                        <label for="pesan" class="form-label">Pesan</label>
                        <textarea class="form-control" id="pesan" name="pesan" rows="5" placeholder="Tulis pesan Anda di sini..." required></textarea>
                    </div>

                    <button type="submit" class="btn-submit">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </div>

    @include('layouts.footer')
</body>