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

        .aktivitas-container {
            min-height: 100vh;
            padding: 100px 20px 80px;
            background: #0a0a0a;
            position: relative;
        }

        .aktivitas-container::before {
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
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            animation: fadeInDown 0.8s ease-out;
        }

        .page-title {
            font-size: 3rem;
            font-weight: 700;
            background: linear-gradient(135deg, #ffffff 0%, #888888 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 0;
        }

        .btn-add {
            padding: 12px 30px;
            background: #ffffff;
            color: #0a0a0a;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-add:hover {
            background: transparent;
            color: #ffffff;
            border: 2px solid #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 10px 40px rgba(255, 255, 255, 0.2);
        }

        .table-card {
            background: #111;
            border: 1px solid #1a1a1a;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #1a1a1a;
        }

        thead th {
            padding: 20px;
            text-align: left;
            font-weight: 600;
            color: #888;
            border-bottom: 2px solid #222;
        }

        tbody tr {
            border-bottom: 1px solid #1a1a1a;
            transition: all 0.3s ease;
        }

        tbody tr:hover {
            background: #1a1a1a;
        }

        tbody td {
            padding: 20px;
            color: #ffffff;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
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

        .btn-action {
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
            margin-right: 5px;
            border: none;
            cursor: pointer;
        }

        .btn-info {
            background: rgba(59, 130, 246, 0.2);
            color: #3b82f6;
            border: 1px solid #3b82f6;
        }

        .btn-info:hover {
            background: #3b82f6;
            color: #ffffff;
        }

        .btn-warning {
            background: rgba(245, 158, 11, 0.2);
            color: #f59e0b;
            border: 1px solid #f59e0b;
        }

        .btn-warning:hover {
            background: #f59e0b;
            color: #ffffff;
        }

        .btn-danger {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
            border: 1px solid #ef4444;
        }

        .btn-danger:hover {
            background: #ef4444;
            color: #ffffff;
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
            .page-header {
                flex-direction: column;
                gap: 20px;
            }

            .page-title {
                font-size: 2rem;
            }

            .table-card {
                overflow-x: auto;
            }

            thead th,
            tbody td {
                padding: 12px;
                font-size: 0.9rem;
            }
        }
    </style>

    <div class="aktivitas-container">
        <div class="content-wrapper">
            <div class="page-header">
                <h2 class="page-title">Daftar Aktivitas</h2>
                <a href="{{ route('aktivitas.create') }}" class="btn-add">+ Tambah Aktivitas</a>
            </div>

            <div class="table-card">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Aktivitas</th>
                                <th>Deskripsi</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead> 
                        <tbody>
                            @foreach($data as $aktivitas)
                            <tr>
                                <td>{{ $aktivitas->nama_aktivitas }}</td>
                                <td>{{ $aktivitas->deskripsi }}</td>
                                <td>{{ $aktivitas->tanggal }}</td>
                                <td>
                                    <span class="status-badge {{ $aktivitas->status ? 'status-selesai' : 'status-belum' }}">
                                        {{ $aktivitas->status ? 'Selesai' : 'Belum Selesai' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('aktivitas.show', $aktivitas->id) }}" class="btn-action btn-info">Lihat</a>
                                    <a href="{{ route('aktivitas.edit', $aktivitas->id) }}" class="btn-action btn-warning">Edit</a>
                                    <form action="{{ route('aktivitas.destroy', $aktivitas->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-danger" onclick="return confirm('Yakin ingin menghapus aktivitas ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.footer')
</body>