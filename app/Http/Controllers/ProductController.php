<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request) {
        $query = Product::query();

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('sku', 'like', "%{$search}%");
        }

        $products = $query->get();

        if ($request->ajax()) {
            return response()->json($products);
        }

        return view('products.index', compact('products'));
    }
    public function create() {
        return view('products.create');
    }
    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|min:3|max:255',
            'sku' => 'required|unique:products,sku|max:20',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Producto creado con éxito.');
    }
    public function edit(Product $product) {
        return view('products.edit', compact('product'));
    }
    public function update(Request $request, Product $product) {
        $validated = $request->validate([
            'name' => 'required|min:3|max:255',
            'sku' => 'required|max:20|unique:products,sku,' . $product->id,
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Producto actualizado correctaente.');
    }
    public function destroy(Product $product) {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Producto eliminado permanentemente.');
    }
}
