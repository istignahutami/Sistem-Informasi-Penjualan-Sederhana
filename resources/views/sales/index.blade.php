<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Sales</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-6">
        <h1 class="text-2xl mb-4">My Purchase History</h1>
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-2 mb-4">{{ session('success') }}</div>
        @endif
        <table class="w-full bg-white shadow rounded">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2">Product</th>
                    <th class="p-2">Quantity</th>
                    <th class="p-2">Total Price</th>
                    <th class="p-2">Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sales as $sale)
                <tr>
                    <td class="p-2">{{ $sale->product->name }}</td>
                    <td class="p-2">{{ $sale->quantity }}</td>
                    <td class="p-2">${{ $sale->total_price }}</td>
                    <td class="p-2">{{ $sale->sale_date->format('Y-m-d') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <a href="{{ route('home') }}" class="mt-4 inline-block text-blue-600">Back to Home</a>
    </div>
</body>
</html>