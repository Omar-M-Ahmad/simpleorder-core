<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_note' => 'nullable|string',
        ]);

        $product = Product::findOrFail($data['product_id']);

        $order = Order::create([
            'customer_name' => $data['customer_name'],
            'customer_phone' => $data['customer_phone'],
            'customer_note' => $data['customer_note'] ?? null,
            'status' => 'new',
            'total_price' => $product->price,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price_at_order' => $product->price,
        ]);

        return back()->with('success', 'تم إرسال طلبك بنجاح، سنقوم بالتواصل معك قريباً.');
    }
}
