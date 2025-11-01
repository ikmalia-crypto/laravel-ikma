<header>
    <h1 class="judul-portofolio">Digital Portofolio</h1>
    <nav>
        <ul>
            <li class="{{ Request()->routeIs('beranda') ? 'active' : '' }}">
                <a href="/">Beranda</a>
            </li>
            <li class="{{ Request()->routeIs('datadiri') ? 'active' : '' }}">
                <a href="/datadiri">Data Diri</a>
            </li>
            <li class="{{ Request()->routeIs('aktivitas') ? 'active' : '' }}">
                <a href="/aktivitas">Aktivitas</a>
            </li>
            <li class="{{ Request()->routeIs('kontak') ? 'active' : '' }}">
                <a href="/kontak">Kontak</a>
            </li>
        </ul>
    </nav>

    <style>
        .judul-portofolio {
            text-align: center;
            margin: 20px 0;
            font-size: 32px;
            font-weight: bold;
            color: #ffffff; /* DIUBAH JADI PUTIH */
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        nav {
            background-color: #1a1a1a; /* DIUBAH JADI DARK GREY */
            padding: 12px 0;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
            border-bottom: 1px solid #333; /* TAMBAH BORDER */
        }

        nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            gap: 30px;
        }

        nav ul li a {
            color: #cccccc; /* WARNA ABU-ABU TERANG */
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            padding: 6px 10px;
            transition: all 0.3s ease;
        }

        nav ul li a:hover,
        nav ul li.active a {
            color: #ffffff; /* HOVER JADI PUTIH */
            text-decoration: none;
        }
    </style>
</header>