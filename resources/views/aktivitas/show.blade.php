<body>
    @include('layouts.header')

    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background-color: #0a0a0a;
            color: #ffffff;
            overflow-x: hidden;
            min-height: 100vh;
        }

        .detail-container {
            min-height: 100vh;
            padding: 100px 20px 80px;
            background: #0a0a0a;
            position: relative;
        }

        .detail-container::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(circle, rgba(255,255,255,0.05) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: moveBackground 20s linear infinite;
            top: 0;
            left: 0;
            z-index: 0;
        }

        @keyframes moveBackground {
            0% { background-position: 0 0; }
            100% { background-position: 50px 50px; }
        }

        .content-wrapper {
            max-width: 700px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .page-title {
            font-size: 3rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 50px;
            background: linear-gradient(135deg, #ffffff 0%, #888888 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: fadeInDown 0.8s ease-out;
        }

        .detail-card {
            background: #111;
            border: 1px solid #1a1a1a;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }

        .card-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 30px;
            color: #ffffff;
            border-bottom: 2px solid #1a1a1a;
            padding-bottom: 15px;
        }

        .detail-item {
            margin-bottom: 25px;
            padding: 20px;
            background: #0a0a0a;
            border-radius: 8px;
            border: 1px solid #1a1a1a;
        }

        .detail-label {
            display: block;
            font-weight: 600;
            color: #888;
            font-size: 0.9rem;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .detail-value {
            color: #ffffff;
            font-size: 1.1rem;
            line-height: 1.6;
        }

        .status-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.95rem;
            font-weight: 600;
        }

        .status-selesai {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
            border: 1px solid #22c55e;
        }

        .status-belum {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
            border: 1px solid #ef4444;
        }

        .btn-back {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 30px;
            background: transparent;
            color: #ffffff;
            text-decoration: none;
            border: 2px solid #1a1a1a;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            border-color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 10px 40px rgba(255, 255, 255, 0.1);
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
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

        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
            }

            .detail-card {
                padding: 25px;
            }

            .card-title {
                font-size: 1.5rem;
            }
        }
    </style>

    <div class="detail-container">
        <div class="content-wrapper">
            <h2 class="page-title">Detail Aktivitas</h2>
            
            <div class="detail-card">
                <h5 class="card-title">{{ $aktivitas->nama_aktivitas }}</h5>
                
                <div class="detail-item">
                    <span class="detail-label">Deskripsi</span>
                    <p class="detail-value">{{ $aktivitas->deskripsi }}</p>
                </div>
                
                <div class="detail-item">
                    <span class="detail-label">Tanggal</span>
                    <p class="detail-value">{{ $aktivitas->tanggal }}</p>
                </div>
                
                <div class="detail-item">
                    <span class="detail-label">Status</span>
                    <p class="detail-value">
                        <span class="status-badge {{ $aktivitas->status ? 'status-selesai' : 'status-belum' }}">
                            {{ $aktivitas->status ? 'Selesai' : 'Belum Selesai' }}
                        </span>
                    </p>
                </div>

                <a href="{{ route('aktivitas.index') }}" class="btn-back">← Kembali ke Daftar</a>
            </div>
        </div>
    </div>

    @include('layouts.footer')
</body>