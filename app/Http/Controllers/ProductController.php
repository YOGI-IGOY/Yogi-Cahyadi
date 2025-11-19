<?php

namespace App\Http\Controllers;

use App\Models\Product; // <-- 1. Import Model Product
use Illuminate\Http\Request;
use Illuminate\View\View; // <-- 2. Import View

class ProductController extends Controller
{
    // Method untuk menampilkan halaman daftar produk
    public function index(): View
    {
        // 3. Ambil semua data produk dari database
        $products = Product::all();

        // 4. Kirim data ke view 'products.index'
        return view('products.index', ['products' => $products]);
    }

    // 1. Menampilkan Form
    public function create()
    {
        return view('products.create');
    }

    // 3. Tampilkan Form Edit
    public function edit($id)
    {
        // Cari data berdasarkan ID, kalau tidak ketemu otomatis 404
        $product = Product::findOrFail($id);
        return view('products.edit', ['product' => $product]);
    }

    // 4. Proses Update Data
    public function update(Request $request, $id)
    {
        // Validasi
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
        ]);

        // Cari data dan update
        $product = Product::findOrFail($id);
        $product->update($request->all());

        return redirect('/products');
    }

    // 5. Proses Hapus Data
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect('/products');
    }

    // 2. Menyimpan Data ke Database
    public function store(Request $request)
    {
        // Validasi data (Wajib diisi)
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
        ]);

        // Simpan ke database
        Product::create($request->all());

        // Kembali ke halaman daftar produk
        return redirect('/products');
    }

}

