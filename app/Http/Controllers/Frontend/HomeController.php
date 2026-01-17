<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke()
    {
        $categories = Category::where('is_active', true)
            ->latest()
            ->take(6)
            ->get();

        $products = Product::where('is_active', true)
            ->latest()
            ->take(6)
            ->get();

        return view('frontend.home', compact('categories', 'products'));
    }
}
