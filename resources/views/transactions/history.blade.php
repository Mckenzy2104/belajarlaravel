<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>History Transaksi - Kedai SanSan</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-zinc-950 text-zinc-100">

    @include('partials.nav')

    <main class="max-w-5xl mx-auto px-4 sm:px-8 py-8">
        <p class="text-xs tracking-[0.3em] text-amber-400 uppercase">Penjualan</p>
        <h1 class="text-3xl font-semibold mt-1">History Transaksi</h1>
        <p class="text-sm text-zinc-400 mt-1 mb-6">Daftar semua transaksi penjualan, dari yang terbaru.</p>

        {{-- Kartu ringkasan --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
            <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-5">
                <p class="text-sm text-zinc-400">Jumlah transaksi</p>
                <p class="text-3xl font-semibold mt-1">{{ $jumlahTransaksi }}</p>
            </div>
            <div class="bg-zinc-900 border border-amber-400/30 rounded-2xl p-5">
                <p class="text-sm text-zinc-400">Total pendapatan</p>
                <p class="text-3xl font-semibold mt-1 text-amber-400">
                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </p>
            </div>
        </div>

        <div class="flex justify-end mb-3"><a href="/transactions/history/pdf" class="border border-zinc-700 hover:border-amber-400 hover:text-amber-400 text-zinc-300 px-4 py-2 rounded-lg transition">Download PDF</a></div>{{-- Tabel history --}}
        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-zinc-400 border-b border-zinc-800">
                        <th class="px-4 py-3 font-medium">No</th>
                        <th class="px-4 py-3 font-medium">No Nota</th>
                        <th class="px-4 py-3 font-medium">Waktu</th>
                        <th class="px-4 py-3 font-medium">Menu</th>
                        <th class="px-4 py-3 font-medium text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $t)
                    <tr class="border-b border-zinc-800 last:border-0 hover:bg-zinc-800/50 align-top">
                        <td class="px-4 py-3 text-zinc-500">{{ $transactions->firstItem() + $loop->index }}</td>
                        <td class="px-4 py-3 font-medium">{{ $t->no_nota }}</td>
                        <td class="px-4 py-3 text-zinc-400 whitespace-nowrap">
                            {{ $t->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-4 py-3">
                            @foreach ($t->details as $d)
                                <div>
                                    {{ $d->product->nama_item }}
                                    <span class="text-zinc-500">
                                        x{{ $d->qty }} @ Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}
                                    </span>
                                </div>
                            @endforeach
                        </td>
                        <td class="px-4 py-3 text-right font-medium">
                            Rp {{ number_format($t->total_harga, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-zinc-500">Belum ada transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Halaman --}}
        <div class="flex justify-between items-center mt-4 text-sm">
            <span class="text-zinc-500">
                Halaman {{ $transactions->currentPage() }} dari {{ $transactions->lastPage() }}
            </span>
            <div class="flex gap-2">
                @if ($transactions->previousPageUrl())
                    <a href="{{ $transactions->previousPageUrl() }}"
                        class="border border-zinc-700 hover:border-amber-400 hover:text-amber-400 text-zinc-300 px-3 py-1.5 rounded-lg transition">
                        &laquo; Sebelumnya
                    </a>
                @endif
                @if ($transactions->nextPageUrl())
                    <a href="{{ $transactions->nextPageUrl() }}"
                        class="border border-zinc-700 hover:border-amber-400 hover:text-amber-400 text-zinc-300 px-3 py-1.5 rounded-lg transition">
                        Selanjutnya &raquo;
                    </a>
                @endif
            </div>
        </div>
    </main>
</body>
</html>