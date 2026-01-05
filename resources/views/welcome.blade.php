<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Toko Online - Berbelanja Mudah</title>
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <nav class="navbar">
        <div class="container flex" style="display: flex; justify-content: space-between; align-items: center;">
            <a href="/" class="navbar-brand">🛍️ Toko Online</a>
            <div class="flex gap-2">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-light">Dashboard</a>
                    <form method="POST" action="{{ url('/logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-light">Register</a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <div class="container">
        <section class="hero mt-6">
            <h1>Selamat Datang di Toko Online Kami</h1>
            <p>Belanja produk berkualitas dengan harga terjangkau. Pengalaman belanja yang mudah dan aman untuk semua kebutuhan Anda.</p>
            <div class="flex gap-2" style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                @auth
                    <a href="{{ route('shop') }}" class="btn btn-primary">Belanja Sekarang</a>
                    <a href="{{ route('sales.index') }}" class="btn btn-light">Riwayat Pembelian</a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-primary">Daftar & Mulai Belanja</a>
                    <a href="{{ route('login') }}" class="btn btn-light">Login Ke Akun</a>
                @endauth
            </div>
        </section>

        <section class="mt-6">
            <h2 style="text-align: center; font-size: 2rem; margin-bottom: 2rem; color: #003d7a; font-weight: 700;">Kenapa Berbelanja di Sini?</h2>
            <div class="grid grid-cols-3">
                <div class="card">
                    <div style="font-size: 3rem; text-align: center; margin-bottom: 1rem;">✓</div>
                    <h3 style="text-align: center; color: #003d7a; font-weight: 700; margin-bottom: 1rem;">Produk Berkualitas</h3>
                    <p style="text-align: center; color: #666;">Kami menjamin semua produk yang dijual adalah produk pilihan dan berkualitas tinggi dari supplier terpercaya.</p>
                </div>
                <div class="card">
                    <div style="font-size: 3rem; text-align: center; margin-bottom: 1rem;">🚀</div>
                    <h3 style="text-align: center; color: #003d7a; font-weight: 700; margin-bottom: 1rem;">Pengiriman Cepat</h3>
                    <p style="text-align: center; color: #666;">Pesanan Anda akan kami proses dan kirimkan dengan cepat ke seluruh Indonesia dengan berbagai pilihan kurir.</p>
                </div>
                <div class="card">
                    <div style="font-size: 3rem; text-align: center; margin-bottom: 1rem;">💰</div>
                    <h3 style="text-align: center; color: #003d7a; font-weight: 700; margin-bottom: 1rem;">Harga Terjangkau</h3>
                    <p style="text-align: center; color: #666;">Nikmati harga yang kompetitif dan berbagai promo menarik setiap harinya untuk produk favorit Anda.</p>
                </div>
            </div>
        </section>

        <section class="mt-6 mb-6">
            <div class="card" style="background: linear-gradient(135deg, #003d7a 0%, #4da6ff 100%); color: white; text-align: center; padding: 3rem;">
                <h2 style="font-size: 2rem; margin-bottom: 1rem;">Siap Berbelanja?</h2>
                <p style="font-size: 1.1rem; margin-bottom: 2rem; opacity: 0.95;">
                    @auth
                        Jelajahi koleksi lengkap produk kami dan temukan barang impian Anda sekarang juga!
                    @else
                        Daftarkan akun Anda sekarang dan nikmati pengalaman berbelanja yang menyenangkan dengan berbagai keuntungan eksklusif.
                    @endauth
                </p>
                @auth
                    <a href="{{ route('shop') }}" class="btn btn-light" style="padding: 0.75rem 2rem; font-weight: 600;">Mulai Belanja →</a>
                @else
                    <a href="{{ route('register') }}" class="btn" style="background-color: white; color: #003d7a; padding: 0.75rem 2rem; font-weight: 600; border-radius: 8px; text-decoration: none; display: inline-block;">Daftar Sekarang</a>
                @endauth
            </div>
        </section>
    </div>

    <footer style="background-color: #003d7a; color: white; text-align: center; padding: 2rem; margin-top: 4rem;">
        <p>&copy; 2025 Toko Online. Semua hak cipta dilindungi. | Belanja Online Terpercaya</p>
    </footer>
</body>
</html>
