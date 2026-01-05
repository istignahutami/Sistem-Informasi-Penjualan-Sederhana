<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - Toko Online</title>
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: 'Instrument Sans', sans-serif;
        }

        .navbar {
            background: linear-gradient(135deg, #003d7a 0%, #4da6ff 100%);
            padding: 1.2rem 0;
            box-shadow: 0 4px 12px rgba(0, 61, 122, 0.15);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
        }

        .navbar .flex {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Dashboard Content */
        .dashboard-wrapper {
            padding: 3rem 0;
        }

        .dashboard-header {
            text-align: center;
            margin-bottom: 3rem;
            animation: slideDown 0.6s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dashboard-header h1 {
            font-size: 2.5rem;
            color: #003d7a;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .dashboard-header p {
            font-size: 1.1rem;
            color: #666;
            font-weight: 500;
        }

        /* Quick Action Cards */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .action-card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            border: 2px solid #e0e0e0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            animation: fadeInUp 0.6s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .action-card:hover {
            border-color: #4da6ff;
            box-shadow: 0 8px 25px rgba(77, 166, 255, 0.2);
            transform: translateY(-4px);
        }

        .action-card h3 {
            font-size: 1.3rem;
            color: #003d7a;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .action-card p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        /* Statistics Section */
        .stats-section {
            background: white;
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
            animation: fadeInUp 0.6s ease 0.2s both;
        }

        .stats-section h3 {
            font-size: 1.3rem;
            color: #003d7a;
            font-weight: 700;
            margin-bottom: 2rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }

        .stat-card {
            padding: 2rem;
            border-radius: 12px;
            text-align: center;
            color: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1rem;
            font-weight: 600;
            opacity: 0.95;
        }

        .stat-blue {
            background: linear-gradient(135deg, #003d7a 0%, #4da6ff 100%);
        }

        .stat-green {
            background: linear-gradient(135deg, #27ae60 0%, #52be80 100%);
        }

        .stat-red {
            background: linear-gradient(135deg, #e74c3c 0%, #ec7063 100%);
        }

        /* Settings Section */
        .settings-section {
            background: white;
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            animation: fadeInUp 0.6s ease 0.4s both;
        }

        .settings-section h3 {
            font-size: 1.3rem;
            color: #003d7a;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .settings-section p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 6px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            font-family: 'Instrument Sans', sans-serif;
        }

        .btn-primary {
            background: linear-gradient(135deg, #003d7a 0%, #4da6ff 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(0, 61, 122, 0.2);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 61, 122, 0.3);
        }

        .btn-light {
            background: white;
            color: #003d7a;
            border: 2px solid #4da6ff;
        }

        .btn-light:hover {
            background: #f0f7ff;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #666 0%, #999 100%);
            color: white;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
        }

        .btn-outline {
            background: white;
            color: #003d7a;
            border: 2px solid #e0e0e0;
        }

        .btn-outline:hover {
            border-color: #4da6ff;
            color: #4da6ff;
            transform: translateY(-2px);
        }

        footer {
            background: #003d7a;
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: 3rem;
            box-shadow: 0 -4px 12px rgba(0, 61, 122, 0.1);
        }

        @media (max-width: 768px) {
            .dashboard-header h1 {
                font-size: 1.8rem;
            }

            .quick-actions {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .stat-number {
                font-size: 2rem;
            }

            .action-buttons {
                flex-direction: column;
            }

            .action-buttons .btn {
                justify-content: center;
                width: 100%;
            }

            .navbar .container {
                flex-direction: column;
                gap: 1rem;
            }

            .navbar .flex {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="/" class="navbar-brand">🛍️ Admin Panel</a>
            <div class="flex">
                <a href="{{ url('/') }}" class="btn btn-light">🏠 Beranda</a>
                <form method="POST" action="{{ url('/logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-secondary">🚪 Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container dashboard-wrapper">
        <!-- Header -->
        <div class="dashboard-header">
            <h1>👨‍💼 Admin Dashboard</h1>
            <p>Selamat datang kembali, <strong>{{ auth()->user()->name }}</strong>! | Kelola toko Anda dengan mudah</p>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <div class="action-card">
                <h3>📦 Manajemen Produk</h3>
                <p>Tambah, edit, atau hapus produk dari katalog toko Anda dengan mudah dan cepat.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary">Kelola Produk →</a>
            </div>

            <div class="action-card">
                <h3>📊 Laporan Penjualan</h3>
                <p>Pantau statistik dan laporan penjualan secara real-time untuk menganalisis performa toko.</p>
                <a href="{{ route('sales.index') }}" class="btn btn-primary">Lihat Penjualan →</a>
            </div>
        </div>

        <!-- Statistics -->
        <div class="stats-section">
            <h3>📈 Ringkasan Statistik Toko</h3>
            <div class="stats-grid">
                <div class="stat-card stat-blue">
                    <div class="stat-number">{{ \App\Models\Product::count() }}</div>
                    <div class="stat-label">📦 Total Produk</div>
                </div>
                
                <div class="stat-card stat-green">
                    <div class="stat-number">{{ \App\Models\Sale::count() }}</div>
                    <div class="stat-label">🛒 Total Penjualan</div>
                </div>
                
                <div class="stat-card stat-red">
                    <div class="stat-number">{{ \App\Models\User::count() }}</div>
                    <div class="stat-label">👥 Total Pengguna</div>
                </div>
            </div>
        </div>

        <!-- Account Settings -->
        <div class="settings-section">
            <h3>⚙️ Pengaturan Akun Admin</h3>
            <p>Kelola profil admin dan pengaturan keamanan akun Anda untuk menjaga keamanan data toko.</p>
            <div class="action-buttons">
                <a href="#" class="btn btn-outline">✏️ Edit Profil</a>
                <a href="#" class="btn btn-outline">🔐 Ubah Password</a>
                <a href="#" class="btn btn-outline">⚡ Preferensi</a>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 Toko Online. Semua hak cipta dilindungi. | Admin Panel</p>
    </footer>
</body>
</html>
