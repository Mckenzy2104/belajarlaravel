<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private function aturan(): array
    {
        return [
            'nama_item' => 'required',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable',
            'category_id' => 'nullable|exists:categories,id',
        ];
    }

    private function pesan(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => ':attribute tidak boleh kurang dari :min.',
            'exists' => ':attribute tidak valid.',
        ];
    }

    private function atribut(): array
    {
        return [
            'nama_item' => 'Nama produk',
            'harga' => 'Harga',
            'stok' => 'Stok',
            'category_id' => 'Kategori',
        ];
    }

    public function index()
    {
        $products = Product::with('category')->get();
        $categories = Category::orderByRaw("nama = 'Lainnya'")->orderBy('nama')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), $this->pesan(), $this->atribut());

        Product::create($data);

        return redirect('/products')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function show(Product $product)
    {
        //
    }

    public function edit(Product $product)
    {
        //
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validateWithBag('update', $this->aturan(), $this->pesan(), $this->atribut());

        $product->update($data);

        return redirect('/products')->with('success', 'Produk berhasil diubah!');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect('/products')->with('success', 'Produk berhasil dihapus!');
    }

    public function downloadPdf()
    {
        $products = Product::all();

        $pdf = Pdf::loadView('products.report', compact('products'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('laporan-produk-kedai-sansan.pdf');
    }
}