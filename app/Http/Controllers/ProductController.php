<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * @group Manajemen Produk
     * Ambil semua produk dengan kategori, pagination, dan search.
     * @queryParam search string Kata kunci pencarian nama produk. Example: laptop
     * @queryParam category_id integer Filter berdasarkan ID kategori. Example: 1
     * @queryParam page integer Halaman pagination. Example: 1
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        return response()->json($query->paginate(10));
    }

    /**
     * @group Manajemen Produk
     * Tambah produk baru dengan upload gambar.
     * @authenticated
     * @bodyParam category_id integer required ID kategori. Example: 1
     * @bodyParam name string required Nama produk. Example: Laptop Gaming
     * @bodyParam description string Deskripsi produk. Example: Spesifikasi tinggi
     * @bodyParam price number required Harga produk. Example: 15000000
     * @bodyParam stock integer required Stok produk. Example: 10
     * @bodyParam image file Foto produk jpg/png maksimal 2MB.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer',
            'image'       => 'nullable|image|max:2048',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);

        return response()->json([
            'message' => 'Produk berhasil ditambahkan',
            'data'    => $product->load('category')
        ], 201);
    }

    /**
     * @group Manajemen Produk
     * Tampilkan detail satu produk.
     * @urlParam id integer required ID Produk. Example: 1
     */
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);

        return response()->json($product);
    }

    /**
     * @group Manajemen Produk
     * Update data produk, gambar opsional.
     * @authenticated
     * @urlParam id integer required ID Produk. Example: 1
     * @bodyParam category_id integer ID kategori. Example: 1
     * @bodyParam name string Nama produk. Example: Laptop Pro
     * @bodyParam description string Deskripsi produk.
     * @bodyParam price number Harga produk. Example: 18000000
     * @bodyParam stock integer Stok produk. Example: 5
     * @bodyParam image file Foto baru opsional.
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return response()->json([
            'message' => 'Produk berhasil diupdate',
            'data'    => $product->load('category')
        ]);
    }

    /**
     * @group Manajemen Produk
     * Hapus produk beserta gambarnya.
     * @authenticated
     * @urlParam id integer required ID Produk. Example: 1
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return response()->json(['message' => 'Produk berhasil dihapus']);
    }
}