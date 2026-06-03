<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Http\Controllers\Controller;

class WebController extends Controller
{

    public function home()
    {
        $categories = Category::get();
        $products = Product::get();

        return view('pages.home', compact('categories', 'products'));
    }
}
