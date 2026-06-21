<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk
     */
    public function index()
    {
        // Mengambil data produk, diurutkan dari yang terbaru, dan diberi pagination 10 data per halaman
        $products = Product::latest()->paginate(10);
        return view('products.index', compact('products'));
    }

    /**
     * Menampilkan form tambah produk
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Menyimpan data produk baru ke database
     */
    public function store(Request $request)
    {
        // 1. Validasi data yang masuk
        $request->validate([
            'image'       => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'title'       => 'required|min:3',
            'description' => 'required|min:10',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer',
        ]);

        // 2. Upload gambar
        $imagePath = $request->file('image')->store('products', 'public');

        // 3. Simpan ke database
        Product::create([
            'image'       => $imagePath,
            'title'       => $request->title,
            'description' => $request->description,
            'price'       => $request->price,
            'stock'       => $request->stock,
        ]);

        // 4. Kembali ke halaman index
        return redirect('/products');
    }

    /**
     * Menampilkan detail produk
     */
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    /**
     * Menampilkan form edit produk
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    /**
     * Mengupdate data produk di database
     */
    public function update(Request $request, $id)
    {
        // 1. Validasi data
        $request->validate([
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'title'       => 'required|min:3',
            'description' => 'required|min:10',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer',
        ]);

        $product = Product::findOrFail($id);

        // 2. Cek apakah ada gambar baru yang diupload
        if ($request->hasFile('image')) {
            // Upload gambar baru
            $newImagePath = $request->file('image')->store('products', 'public');

            // Hapus gambar lama dari folder
            if (Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            // Update dengan gambar baru
            $product->update([
                'image'       => $newImagePath,
                'title'       => $request->title,
                'description' => $request->description,
                'price'       => $request->price,
                'stock'       => $request->stock,
            ]);
        } else {
            // Update tanpa mengganti gambar
            $product->update([
                'title'       => $request->title,
                'description' => $request->description,
                'price'       => $request->price,
                'stock'       => $request->stock,
            ]);
        }

        // 3. Kembali ke halaman index
        return redirect('/products');
    }

    /**
     * Menghapus data produk
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Hapus file gambar dari folder storage terlebih dahulu
        if (Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        // Hapus data dari database
        $product->delete();

        return redirect('/products');
    }
}