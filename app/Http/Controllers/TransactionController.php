<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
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

    public function historyPdf()
    {
        $transactions = Transaction::with('details.product')->latest()->get();
        $jumlahTransaksi = $transactions->count();
        $totalPendapatan = $transactions->sum('total_harga');

        $pdf = Pdf::loadView('transactions.history_pdf', compact('transactions', 'jumlahTransaksi', 'totalPendapatan'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('history-transaksi-kedai-sansan.pdf');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1|max:10',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
        ], [
            'items.required' => 'Tambahkan minimal satu menu.',
            'items.min' => 'Tambahkan minimal satu menu.',
            'items.max' => 'Maksimal 10 menu dalam satu transaksi.',
            'items.*.product_id.required' => 'Pilih menu pada setiap baris.',
            'items.*.product_id.exists' => 'Menu tidak ditemukan.',
            'items.*.qty.required' => 'Jumlah wajib diisi.',
            'items.*.qty.integer' => 'Jumlah harus berupa angka bulat.',
            'items.*.qty.min' => 'Jumlah minimal 1.',
        ]);

        // Gabungkan baris yang memilih menu sama, jumlahnya dijumlahkan
        $gabung = [];
        foreach ($data['items'] as $item) {
            $id = (int) $item['product_id'];
            $gabung[$id] = ($gabung[$id] ?? 0) + (int) $item['qty'];
        }

        $transaksi = DB::transaction(function () use ($gabung) {
            $products = Product::whereIn('id', array_keys($gabung))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $total = 0;
            foreach ($gabung as $id => $qty) {
                $product = $products[$id];

                if ($product->stok < $qty) {
                    throw ValidationException::withMessages([
                        'items' => 'Stok ' . $product->nama_item . ' tidak cukup. Sisa stok: ' . $product->stok . '.',
                    ]);
                }

                $total += $product->harga * $qty;
            }

            $transaksi = Transaction::create([
                'no_nota' => 'TRX-' . now('Asia/Jakarta')->format('Ymd-His') . '-' . random_int(100, 999),
                'total_harga' => $total,
            ]);

            foreach ($gabung as $id => $qty) {
                $product = $products[$id];

                $transaksi->details()->create([
                    'product_id' => $id,
                    'qty' => $qty,
                    'harga_satuan' => $product->harga,
                    'subtotal' => $product->harga * $qty,
                ]);

                $product->decrement('stok', $qty);
            }

            return $transaksi;
        });

        return redirect('/transactions')
            ->with('success', 'Transaksi ' . $transaksi->no_nota . ' berhasil disimpan (' . count($gabung) . ' menu).');
    }
}