<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * @group Manajemen Kategori
     * Ambil semua kategori.
     */
    public function index()
    {
        return response()->json(Category::all());
    }

    /**
     * @group Manajemen Kategori
     * Tambah kategori baru.
     * @authenticated
     * @bodyParam name string required Nama kategori. Example: Elektronik
     * @bodyParam description string Deskripsi kategori. Example: Produk elektronik
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:categories',
        ]);

        $category = Category::create($request->all());

        return response()->json([
            'message' => 'Kategori berhasil ditambahkan',
            'data'    => $category
        ], 201);
    }

    /**
     * @group Manajemen Kategori
     * Tampilkan detail satu kategori.
     * @urlParam id integer required ID Kategori. Example: 1
     */
    public function show($id)
    {
        $category = Category::findOrFail($id);
        return response()->json($category);
    }

    /**
     * @group Manajemen Kategori
     * Update kategori.
     * @authenticated
     * @urlParam id integer required ID Kategori. Example: 1
     * @bodyParam name string Nama kategori. Example: Elektronik
     * @bodyParam description string Deskripsi kategori.
     */
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $category->update($request->all());

        return response()->json([
            'message' => 'Kategori berhasil diupdate',
            'data'    => $category
        ]);
    }

    /**
     * @group Manajemen Kategori
     * Hapus kategori.
     * @authenticated
     * @urlParam id integer required ID Kategori. Example: 1
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return response()->json(['message' => 'Kategori berhasil dihapus']);
    }
}