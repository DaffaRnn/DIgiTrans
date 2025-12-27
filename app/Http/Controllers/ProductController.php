<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // =========================
    // INDEX
    // =========================
    public function index()
    {
        $products = Product::latest()->get();
        return view('product.index', compact('products'), ['title' => 'Product']);
    }

    // =========================
    // STORE
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'desc'  => 'required|string',
            'price' => 'required|numeric',
            'image' => 'required|image|max:2048', // wajib upload
        ]);

        // simpan gambar
        $path = $request->file('image')->store('product', 'public');

        Product::create([
            'name'  => $request->name,
            'desc'  => $request->desc,
            'price' => $request->price,
            'image' => $path,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'desc'  => 'required|string',
            'price' => 'required|numeric',
            'image' => 'nullable|image|max:2048', // optional update
        ]);

        $data = $request->only(['name', 'desc', 'price']);

        // Jika user upload gambar baru
        if ($request->hasFile('image')) {

            // hapus gambar lama
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            // upload gambar baru
            $data['image'] = $request->file('image')->store('product', 'public');
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diupdate!');
    }

    // =========================
    // DELETE
    // =========================
    public function destroy(Product $product)
    {
        // hapus gambar
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus!');
    }
}
