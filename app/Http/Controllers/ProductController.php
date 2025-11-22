<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $products = Product::with('category')
            ->when($search, function ($query, $search) {
                return $query->where('nama', 'like', "%{$search}%");
            })
            ->latest()->paginate(10);

        return view('product.index', compact('products', 'search'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('product.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'deskripsi' => 'nullable|string'
        ]);

        Product::create([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'category_id' => $request->category_id,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('product.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('product.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'deskripsi' => 'nullable|string'
        ]);

        $product->update([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'category_id' => $request->category_id,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('product.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('product.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function search(Request $request)
    {
        $search = $request->input('q');
        $products = Product::with('category')
            ->where('nama', 'like', "%{$search}%")
            ->get();

        return response()->json($products);
    }
}