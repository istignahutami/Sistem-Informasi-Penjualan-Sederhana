<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shop - Toko Online</title>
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
        <div class="mt-6">
            <h1 class="mb-4">Koleksi Produk Kami</h1>
            
            @if(session('success'))
                <div class="alert alert-success mb-4">{{ session('success') }}</div>
            @endif

            @if($products->count() > 0)
                <div class="product-grid">
                    @foreach($products as $product)
                    <div class="product-card">
                        <div class="product-image" style="background: linear-gradient(135deg, #003d7a 0%, #4da6ff 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem;">
                            📦
                        </div>
                        <div class="product-info">
                            <h3 class="product-name">{{ $product->name }}</h3>
                            <p class="product-description">{{ $product->description }}</p>
                            <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                            <p style="font-size: 0.9rem; color: #666; margin-bottom: 1rem;">
                                Stock: <strong>{{ $product->stock }}</strong>
                            </p>
                            
                            @if($product->stock > 0)
                                <form method="POST" action="{{ route('sales.store', $product) }}" style="display: flex; gap: 0.5rem;">
                                    @csrf
                                    <input type="number" name="quantity" min="1" max="{{ $product->stock }}" value="1" class="flex-1" style="padding: 0.5rem; border: 1px solid #e0e0e0; border-radius: 6px; font-size: 0.9rem;">
                                    <button type="submit" class="btn btn-success">Beli</button>
                                </form>
                            @else
                                <div class="alert alert-danger" style="margin-bottom: 0;">Stok Habis</div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-info mb-4">Tidak ada produk yang tersedia saat ini.</div>
            @endif

            <div class="mt-6 mb-6">
                <a href="{{ route('home') }}" class="btn btn-outline">← Kembali ke Beranda</a>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 Toko Online. Semua hak cipta dilindungi. | Belanja Online Terpercaya</p>
    </footer>
</body>
</html>