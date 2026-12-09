<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function index()
    {
        $products = Product::where('stok', '>', 0)->orderBy('nama_item')->get();
        $transactions = Transaction::with('details.product')->latest()->take(10)->get();

        return view('transactions.index', compact('products', 'transactions'));
    }

    public function history()
    {
        $transactions = Transaction::with('details.product')->latest()->paginate(10);
        $jumlahTransaksi = Transaction::count();
        $totalPendapatan = Transaction::sum('total_harga');

        return view('transactions.history', compact('transactions', 'jumlahTransaksi', 'totalPendapatan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1',
        ], [
            'product_id.required' => 'Pilih barang terlebih dahulu.',
            'product_id.exists' => 'Barang tidak ditemukan.',
            'qty.required' => 'Jumlah wajib diisi.',
            'qty.integer' => 'Jumlah harus berupa angka bulat.',
            'qty.min' => 'Jumlah minimal 1.',
        ]);

        $transaksi = DB::transaction(function () use ($data) {
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);

            if ($product->stok < $data['qty']) {
                throw ValidationException::withMessages([
                    'qty' => 'Stok ' . $product->nama_item . ' tidak cukup. Sisa stok: ' . $product->stok . '.',
                ]);
            }

            $subtotal = $product->harga * $data['qty'];

            $transaksi = Transaction::create([
                'no_nota' => 'TRX-' . now('Asia/Jakarta')->format('Ymd-His') . '-' . random_int(100, 999),
                'total_harga' => $subtotal,
            ]);

            $transaksi->details()->create([
                'product_id' => $product->id,
                'qty' => $data['qty'],
                'harga_satuan' => $product->harga,
                'subtotal' => $subtotal,
            ]);

            $product->decrement('stok', $data['qty']);

            return $transaksi;
        });

        return redirect('/transactions')
            ->with('success', 'Transaksi ' . $transaksi->no_nota . ' berhasil disimpan.');
    }
}