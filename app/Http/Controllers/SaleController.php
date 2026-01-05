<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SaleController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        if ($product->stock < $request->quantity) {
            return back()->withErrors(['quantity' => 'Not enough stock.']);
        }

        $totalPrice = $product->price * $request->quantity;

        Sale::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'total_price' => $totalPrice,
            'sale_date' => now(),
        ]);

        // Kurangi stock
        $product->decrement('stock', $request->quantity);

        return redirect()->route('shop')->with('success', 'Purchase successful.');
    }

    public function index()
    {
        $sales = Sale::where('user_id', Auth::id())->with('product')->get();
        return view('sales.index', compact('sales'));
    }
}
