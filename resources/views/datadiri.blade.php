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

        .datadiri-container {
            min-height: 100vh;
            padding: 100px 20px 80px;
            background: #0a0a0a;
            position: relative;
        }

        /* Animated background dots */
        .datadiri-container::before {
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
            0% {
                background-position: 0 0;
            }
            100% {
                background-position: 50px 50px;
            }
        }

        .content-wrapper {
            max-width: 900px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .page-title {
            font-size: 3rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #ffffff 0%, #888888 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: fadeInDown 0.8s ease-out;
        }

        .page-subtitle {
            text-align: center;
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 60px;
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }

        .profile-card {
            background: #111;
            border: 1px solid #1a1a1a;
            border-radius: 12px;
            padding: 50px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            animation: fadeInUp 0.8s ease-out 0.4s both;
            transition: all 0.3s ease;
        }

        .profile-card:hover {
            border-color: #333;
            transform: translateY(-5px);
        }

        .profile-content {
            display: flex;
            gap: 50px;
            align-items: center;
        }

        .profile-photo {
            flex-shrink: 0;
        }

        .profile-photo img {
            width: 200px;
            height: 240px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #1a1a1a;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            transition: all 0.3s ease;
        }

        .profile-photo img:hover {
            border-color: #333;
            transform: scale(1.05);
        }

        .profile-info {
            flex: 1;
        }

        .info-table {
            width: 100%;
        }

        .info-table tr {
            border-bottom: 1px solid #1a1a1a;
        }

        .info-table tr:last-child {
            border-bottom: none;
        }

        .info-table th {
            padding: 20px 0;
            font-weight: 600;
            color: #888;
            text-align: left;
            width: 150px;
            font-size: 1rem;
        }

        .info-table td {
            padding: 20px 0;
            color: #ffffff;
            text-align: left;
            font-size: 1rem;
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

        /* Responsive */
        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
            }

            .page-subtitle {
                font-size: 1rem;
            }

            .profile-card {
                padding: 30px;
            }

            .profile-content {
                flex-direction: column;
                gap: 30px;
                text-align: center;
            }

            .profile-photo img {
                width: 180px;
                height: 220px;
            }

            .info-table th,
            .info-table td {
                display: block;
                width: 100%;
                text-align: center;
                padding: 10px 0;
            }

            .info-table th {
                padding-bottom: 5px;
            }

            .info-table td {
                padding-top: 5px;
                padding-bottom: 20px;
            }
        }
    </style>

    <div class="datadiri-container">
        <div class="content-wrapper">
            <h2 class="page-title">Data Diri</h2>
            <p class="page-subtitle">Selamat datang di halaman data diri saya!</p>
            
            <div class="profile-card">
                <div class="profile-content">
                    {{-- Kolom Foto --}}
                    <div class="profile-photo">
                        <img src="{{ asset('images/download.jpg') }}" alt="Foto Profil">
                    </div>

                    {{-- Kolom Biodata --}}
                    <div class="profile-info">
                        <table class="info-table">
                            <tr>
                                <th>Nama</th>
                                <td>: Fatikha Ikmalia</td>
                            </tr>
                            <tr>
                                <th>NIM</th>
                                <td>: 2023150019</td>
                            </tr>
                            <tr>
                                <th>Program Studi</th>
                                <td>: Teknik Informatika</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>: Ikmalia@gmail.com</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.footer')
</body>