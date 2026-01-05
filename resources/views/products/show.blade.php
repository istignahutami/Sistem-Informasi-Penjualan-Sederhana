<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product Details</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="w-full max-w-md bg-white p-6 rounded shadow">
        <h1 class="text-2xl mb-4">{{ $product->name }}</h1>
        <p class="mb-2"><strong>Description:</strong> {{ $product->description }}</p>
        <p class="mb-2"><strong>Price:</strong> ${{ $product->price }}</p>
        <p class="mb-4"><strong>Stock:</strong> {{ $product->stock }}</p>
        <a href="{{ route('products.index') }}" class="text-blue-600">Back to Products</a>
    </div>
</body>
</html>