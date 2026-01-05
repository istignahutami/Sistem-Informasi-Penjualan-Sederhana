<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Product</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="w-full max-w-md bg-white p-6 rounded shadow">
        <h1 class="text-2xl mb-4">Add Product</h1>
        <form method="POST" action="{{ route('products.store') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium">Name</label>
                <input type="text" name="name" required class="w-full border px-3 py-2 rounded">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium">Description</label>
                <textarea name="description" class="w-full border px-3 py-2 rounded"></textarea>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium">Price</label>
                <input type="number" step="0.01" name="price" required class="w-full border px-3 py-2 rounded">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium">Stock</label>
                <input type="number" name="stock" required class="w-full border px-3 py-2 rounded">
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Add Product</button>
        </form>
        <a href="{{ route('products.index') }}" class="mt-4 inline-block text-blue-600">Back</a>
    </div>
</body>
</html>