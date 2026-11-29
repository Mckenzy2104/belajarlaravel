<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_item' => 'required',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
            'deskripsi' => 'nullable',
        ]);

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
        $data = $request->validate([
            'nama_item' => 'required',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
            'deskripsi' => 'nullable',
        ]);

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

        return $pdf->download('laporan-produk-myflorist.pdf');
    }
}