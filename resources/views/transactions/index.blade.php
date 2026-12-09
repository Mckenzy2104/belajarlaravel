<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transaksi - MyFlorist</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-zinc-950 text-zinc-100">

    @include('partials.nav')

    <main class="max-w-3xl mx-auto px-4 sm:px-8 py-8">
        <p class="text-xs tracking-[0.3em] text-amber-400 uppercase">Penjualan</p>
        <h1 class="text-3xl font-semibold mt-1">Input Transaksi</h1>
        <p class="text-sm text-zinc-400 mt-1 mb-6">Pilih barang dan jumlahnya, stok akan berkurang otomatis.</p>

        @if (session('success'))
            <div class="bg-emerald-950 border border-emerald-900 text-emerald-300 p-3 rounded-lg text-sm mb-6">
                {{ session('success') }}
            </div>
        @endif

        <form action="/transactions" method="POST"
            class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 space-y-4">
            @csrf

            <div>
                <label for="product_id" class="block text-sm font-medium text-zinc-300 mb-1">Pilih Barang</label>
                <select name="product_id" id="product_id"
                    class="bg-zinc-950 border {{ $errors->has('product_id') ? 'border-red-500' : 'border-zinc-700' }} text-zinc-100 p-2.5 w-full rounded-lg focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400">
                    <option value="" class="bg-zinc-900">-- Pilih Item --</option>
                    @foreach ($products as $p)
                        <option value="{{ $p->id }}" data-harga="{{ $p->harga }}" data-stok="{{ $p->stok }}"
                            class="bg-zinc-900" @selected(old('product_id') == $p->id)>
                            {{ $p->nama_item }} (stok {{ $p->stok }})
                        </option>
                    @endforeach
                </select>
                @error('product_id')
                    <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="qty" class="block text-sm font-medium text-zinc-300 mb-1">Jumlah</label>
                <input type="number" name="qty" id="qty" min="1" value="{{ old('qty', 1) }}"
                    class="bg-zinc-950 border {{ $errors->has('qty') ? 'border-red-500' : 'border-zinc-700' }} text-zinc-100 p-2.5 w-full rounded-lg focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400">
                @error('qty')
                    <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-between items-center bg-zinc-950 border border-zinc-800 rounded-lg px-4 py-3">
                <div>
                    <p class="text-xs text-zinc-500">Harga satuan</p>
                    <p id="hargaSatuan" class="text-sm">-</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-zinc-500">Total</p>
                    <p id="totalHarga" class="text-xl font-semibold text-amber-400">Rp 0</p>
                </div>
            </div>

            <button type="submit"
                class="w-full bg-amber-400 hover:bg-amber-300 text-zinc-950 font-semibold py-2.5 rounded-lg transition">
                Simpan Transaksi
            </button>
        </form>

        <h2 class="text-lg font-semibold mt-10 mb-3">Riwayat transaksi terakhir</h2>
        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-zinc-400 border-b border-zinc-800">
                        <th class="px-4 py-3 font-medium">No Nota</th>
                        <th class="px-4 py-3 font-medium">Waktu</th>
                        <th class="px-4 py-3 font-medium">Barang</th>
                        <th class="px-4 py-3 font-medium text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $t)
                    <tr class="border-b border-zinc-800 last:border-0">
                        <td class="px-4 py-3 font-medium">{{ $t->no_nota }}</td>
                        <td class="px-4 py-3 text-zinc-400">{{ $t->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3">
                            @foreach ($t->details as $d)
                                <div>{{ $d->product->nama_item }} <span class="text-zinc-500">x{{ $d->qty }}</span></div>
                            @endforeach
                        </td>
                        <td class="px-4 py-3 text-right">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-zinc-500">Belum ada transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

    <script>
        const pilih = document.getElementById('product_id');
        const qty = document.getElementById('qty');
        const hargaSatuan = document.getElementById('hargaSatuan');
        const totalHarga = document.getElementById('totalHarga');

        function rupiah(angka) {
            return 'Rp ' + Number(angka).toLocaleString('id-ID');
        }

        function hitung() {
            const opsi = pilih.options[pilih.selectedIndex];
            const harga = Number(opsi.dataset.harga || 0);
            const stok = Number(opsi.dataset.stok || 0);
            const jumlah = Number(qty.value || 0);

            if (stok > 0) { qty.max = stok; } else { qty.removeAttribute('max'); }

            hargaSatuan.textContent = harga ? rupiah(harga) : '-';
            totalHarga.textContent = rupiah(harga * jumlah);
        }

        pilih.addEventListener('change', hitung);
        qty.addEventListener('input', hitung);
        hitung();
    </script>
</body>
</html>