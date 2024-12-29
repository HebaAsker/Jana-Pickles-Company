<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;

class ProductSubCategoryController extends Controller
{
    public function index()
    {
        $sub_categories = ProductSubCategory::with('category')->paginate(10);
        return view('admin.product_subcategory.index', compact('sub_categories'));
    }

    public function create()
    {
        $categories = ProductCategory::all();
        return view('admin.product_subcategory.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'capacity' => 'nullable|string',
            'category_id' => 'required|exists:product_categories,id',
        ]);
        ProductSubCategory::create($request->all());
        return redirect()->route('admin.subcategories.index')->with('success', __('keywords.subcategory.created'));
    }

    public function show(ProductSubCategory $subcategory)
    {
        return view('admin.product_subcategory.show', compact('subcategory'));
    }

    public function edit(ProductSubCategory $subcategory)
    {
        $categories = ProductCategory::all();
        return view('admin.product_subcategory.edit', compact('subcategory', 'categories'));
    }

    public function update(Request $request, ProductSubCategory $subcategory)
    {
        $request->validate([
            'capacity' => 'nullable|string',
            'category_id' => 'required|exists:product_categories,id',
        ]);
        $subcategory->update($request->all());
        return redirect()->route('admin.subcategories.index')->with('success', __('keywords.subcategory.updated'));
    }

    public function destroy(ProductSubCategory $subcategory)
    {
        try {
            $subcategory->delete();
            return redirect()->route('admin.subcategories.index')->with('success', __('keywords.subcategory.deleted'));
        } catch (\Throwable $th) {
            $subcategory->delete();
            return redirect()->route('admin.subcategories.index')->with('error', __('keywords.not_deleted'));
        }
    }
}
