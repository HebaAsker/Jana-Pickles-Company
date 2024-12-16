<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use App\Http\Requests\ProductRequest;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category'])->paginate(10);
        return view('admin.product.index', compact('products'));
    }

    public function create()
    {
        $categories = ProductCategory::all();
        return view('admin.product.create', compact('categories'));
    }

    public function store(ProductRequest $request)
    {
        $existing_product = Product::where('name', $request->name)
            ->where('category_id', $request->category_id)
            ->first();

        if ($existing_product) {

            $existing_product->update([
                'quantity' => $existing_product->quantity + $request->quantity,
            ]);
            return redirect()->route('admin.products.index')->with('success', __('keywords.product.updated'));
        }

        // If it does not exist, create a new product
        Product::create($request->validated());
        return redirect()->route('admin.products.index')->with('success', __('keywords.product.created'));
    }

    public function show(Product $product)
    {
        return view('admin.product.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = ProductCategory::all();
        return view('admin.product.edit', compact('product', 'categories'));
    }

    public function update(ProductRequest $request, Product $product)
    {
        $product->update($request->validated());
        return redirect()->route('admin.products.index')->with('success', __('keywords.product.updated'));
    }

    public function destroy(Product $product)
    {
        try {
            $product->delete();
            return redirect()->route('admin.products.index')->with('success', __('keywords.product.deleted'));
        } catch (\Throwable $th) {
            $product->delete();
            return redirect()->route('admin.products.index')->with('error', __('keywords.not_deleted'));
        }
    }
}
