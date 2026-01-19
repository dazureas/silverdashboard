<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\ProductVariant;
use App\Models\Product;

class ProductVariantController extends Controller
{
    public function index()
    {
        $variants = ProductVariant::with('product')->latest()->paginate(10);
        return view('admin.variants.index', compact('variants'));
    }

    public function create()
    {
        $products = Product::all();
        return view('admin.variants.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'weight_gram' => 'required|numeric|min:0',
            'sku' => 'nullable|string|max:255',
        ]);

        ProductVariant::create($request->all());

        return redirect()->route('product-variants.index')->with('success', 'Varian berhasil ditambahkan.');
    }

    public function edit(ProductVariant $productVariant)
    {
        $products = Product::all();
        return view('admin.variants.edit', compact('productVariant', 'products'));
    }

    public function update(Request $request, ProductVariant $productVariant)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'weight_gram' => 'required|numeric|min:0',
            'sku' => 'nullable|string|max:255',
        ]);

        $productVariant->update($request->all());

        return redirect()->route('product-variants.index')->with('success', 'Varian berhasil diperbarui.');
    }

    public function destroy(ProductVariant $productVariant)
    {
        $productVariant->delete();
        return redirect()->route('product-variants.index')->with('success', 'Varian berhasil dihapus.');
    }
}
