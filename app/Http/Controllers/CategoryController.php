<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Tampilkan daftar kategori
     */
    public function index()
    {
        $categories = Category::latest()->get();
        return view('categories.index', compact('categories'));
    }

    /**
     * Simpan kategori baru (via Modal)
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories,name|max:255',
        ]);

        Category::create([
            'name' => $request->name
        ]);

        return redirect()->back()->with('success', 'Kategori baru berhasil ditambahkan!');
    }

    /**
     * Update kategori (via Modal Edit)
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|max:255|unique:categories,name,' . $category->id,
        ]);

        $category->update([
            'name' => $request->name
        ]);

        return redirect()->back()->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * Hapus kategori dengan proteksi relasi
     */
    public function destroy(Category $category)
    {
        // Cek apakah ada aset yang terhubung ke kategori ini
        if ($category->assets()->count() > 0) {
            return redirect()->back()->with('error', 'Gagal! Kategori ini tidak bisa dihapus karena masih digunakan oleh beberapa aset.');
        }

        $category->delete();
        return redirect()->back()->with('success', 'Kategori berhasil dihapus dari sistem.');
    }

    // Method create, show, dan edit dikosongkan karena kita pakai sistem Modal di halaman Index
    public function create() { return redirect()->route('categories.index'); }
    public function show(string $id) { return redirect()->route('categories.index'); }
    public function edit(string $id) { return redirect()->route('categories.index'); }
}