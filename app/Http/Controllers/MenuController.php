<?php

namespace App\Http\Controllers;

use App\Models\Category;

class MenuController extends Controller
{
    public function index()
    {
        $categories = Category::whereHas('products', function ($query) {
                $query->where('is_active', true);
            })
            ->with(['products' => function ($query) {
                $query->where('is_active', true)
                      ->orderBy('product_name');
            }])
            ->orderBy('id')
            ->get();

        return view('menu', compact('categories'));
    }
}
