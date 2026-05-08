<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    // =========================
    // 1. READ - TAMPIL TABEL
    // =========================
    public function index()
    {
        // Mengambil kategori beserta hitungan jumlah produknya
        $categories = Category::withCount('products')->get();
        
        // Pastikan nama file: resources/views/admin/category_form.blade.php
        return view('admin.category_form', compact('categories'));
    }

    // =========================
    // 2. CREATE - TAMPIL FORM INPUT
    // =========================
    public function create()
    {
        // Pastikan nama file: resources/views/admin/category_create.blade.php
        return view('admin.category_create');
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:100|unique:categories,category_name'
        ], [
            'category_name.required' => 'Nama kategori wajib diisi',
            'category_name.unique'   => 'Nama kategori sudah ada',
        ]);

        Category::create([
            'category_name' => $request->category_name
        ]);

        // Redirect ke route name agar lebih aman
        return redirect()->route('category.index')
            ->with('success', 'Kategori baru berhasil ditambahkan ke warisan Arango!');
    }

    // =========================
    // 3. UPDATE
    // =========================

    // Tampilkan form edit
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        // Jika kamu belum buat category_edit, bisa pakai category_create dengan penyesuaian
        return view('admin.category_edit', compact('category'));
    }

    // Proses update
    public function update(Request $request, $id)
    {
        $request->validate([
            'category_name' => 'required|string|max:100|unique:categories,category_name,' . $id
        ], [
            'category_name.required' => 'Nama kategori wajib diisi',
            'category_name.unique'   => 'Nama kategori sudah ada',
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'category_name' => $request->category_name
        ]);

        return redirect()->route('category.index')
            ->with('success', 'Nama kategori berhasil diperbarui!');
    }

    // =========================
    // 4. DELETE
    // =========================
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        
        // Opsional: Cek jika kategori masih punya produk sebelum dihapus
        if ($category->products()->count() > 0) {
            return redirect()->route('category.index')
                ->with('error', 'Kategori tidak bisa dihapus karena masih memiliki produk!');
        }

        $category->delete();

        return redirect()->route('category.index')
            ->with('success', 'Kategori telah dihapus.');
    }
}