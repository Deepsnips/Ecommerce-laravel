<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display a listing of products
     */
    public function index(): View
    {
        $query = Product::where('status', 'active')->with('category');

        if (request()->has('category') && request()->category) {
            $query->where('category_id', request()->category);
        }

        if (request()->has('search') && request()->search) {
            $query->where('name', 'like', '%' . request()->search . '%');
        }

        $products = $query->latest()->paginate(12);
        $categories = Category::all();

        return view('customer.products.index', compact('products', 'categories'));
    }

    /**
     * Display the specified product
     */
    public function show(Product $product): View
    {
        if ($product->status !== 'active') {
            abort(404);
        }

        $product->load('category');
        return view('customer.products.show', compact('product'));
    }
}
