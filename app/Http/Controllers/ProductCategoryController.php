<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductCategory;

class ProductCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = ProductCategory::paginate(10);
        return view('admin.product_category.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.product_category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        ProductCategory::create($request->all());
        return redirect()->route('admin.categories.index')->with('success', __('keywords.category.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductCategory $category)
    {
        return view('admin.product_category.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductCategory $category)
    {
        return view('admin.product_category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProductCategory $category)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $category->update($request->all());
        return redirect()->route('admin.categories.index')->with('success', __('keywords.category.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductCategory $category)
    {
        try {
            $category->delete();
            return redirect()->route('admin.categories.index')->with('success', __('keywords.category.deleted'));
        } catch (\Throwable $th) {

            return redirect()->route('admin.categories.index')->with('error', __('keywords.not_deleted'));
        }
    }
}
