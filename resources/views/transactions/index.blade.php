<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transaksi - Kedai SanSan</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-zinc-950 text-zinc-100">

    @include('partials.nav')

    @php
        $dataProduk = $products->map(fn ($p) => [
            'id' => $p->id,
            'nama' => $p->nama_item,
            'harga' => $p->harga,
            'stok' => $p->stok,
        ])->values();
    @endphp

    <main class="max-w-3xl mx-auto px-4 sm:px-8 py-8">
        <p class="text-xs tracking-[0.3em] text-amber-400 uppercase">Penjualan</p>
        <h1 class="text-3xl font-semibold mt-1">Input Transaksi</h1>
        <p class="text-sm text-zinc-400 mt-1 mb-6">Pilih menu dan jumlahnya, stok akan berkurang otomatis.</p>

        @if (session('success'))
            <div class="bg-emerald-950 border border-emerald-900 text-emerald-300 p-3 rounded-lg text-sm mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if ($products->isEmpty())
            <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 text-center text-zinc-400">
                Belum ada menu dengan stok tersedia. Tambahkan menu dulu di halaman
                <a href="/products" class="text-amber-400 hover:underline">Menu</a>.
            </div>
        @else
        <form action="/transactions" method="POST"
            class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 space-y-4">
            @csrf

            @if ($errors->any())
                <div class="bg-red-950 border border-red-900 text-red-300 p-3 rounded-lg text-sm space-y-1">
                    @foreach (collect($errors->all())->unique() as $pesan)
                        <p>{{ $pesan }}</p>
                    @endforeach
                </div>
            @endif

            <div class="hidden sm:flex gap-2 text-xs text-zinc-500 px-1">
                <span class="flex-1">Menu</span>
                <span class="w-24">Jumlah</span>
                <span class="w-32 text-right">Subtotal</span>
                <span class="w-9"></span>
            </div>

            <div id="baris" class="space-y-3"></div>

            <div class="flex items-center justify-between">
                <button type="button" id="tambah"
                    class="border border-zinc-700 hover:border-amber-400 hover:text-amber-400 text-zinc-300 px-4 py-2 rounded-lg transition">
                    + Tambah Menu
                </button>
                <span id="hitungan" class="text-xs text-zinc-500"></span>
            </div>

            <div class="flex justify-between items-center bg-zinc-950 border border-zinc-800 rounded-lg px-4 py-3">
                <p class="text-sm text-zinc-400">Total</p>
                <p id="totalHarga" class="text-xl font-semibold text-amber-400">Rp 0</p>
            </div>

            <button type="submit"
                class="w-full bg-amber-400 hover:bg-amber-300 text-zinc-950 font-semibold py-2.5 rounded-lg transition">
                Simpan Transaksi
            </button>
        </form>
        @endif

        <h2 class="text-lg font-semibold mt-10 mb-3">Riwayat transaksi terakhir</h2>
        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-zinc-400 border-b border-zinc-800">
                        <th class="px-4 py-3 font-medium">No Nota</th>
                        <th class="px-4 py-3 font-medium">Waktu</th>
                        <th class="px-4 py-3 font-medium">Menu</th>
                        <th class="px-4 py-3 font-medium text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $t)
                    <tr class="border-b border-zinc-800 last:border-0 align-top">
                        <td class="px-4 py-3 font-medium">{{ $t->no_nota }}</td>
                        <td class="px-4 py-3 text-zinc-400 whitespace-nowrap">{{ $t->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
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

    @if (! $products->isEmpty())
    <script>
        const produk = @js($dataProduk);
        const awal = @js(old('items', [['product_id' => '', 'qty' => 1]]));
        const MAKS = 10;
        let urutan = 0;

        const wadah = document.getElementById('baris');
        const tombolTambah = document.getElementById('tambah');
        const hitungan = document.getElementById('hitungan');
        const totalEl = document.getElementById('totalHarga');

        const kelasInput = 'bg-zinc-950 border border-zinc-700 text-zinc-100 p-2.5 rounded-lg focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400';

        function rupiah(angka) {
            return 'Rp ' + Number(angka).toLocaleString('id-ID');
        }

        function cari(id) {
            return produk.find(function (p) { return String(p.id) === String(id); });
        }

        function buatBaris(idProduk, qty) {
            const i = urutan++;

            const baris = document.createElement('div');
            baris.className = 'baris-menu flex flex-col sm:flex-row gap-2 sm:items-center';

            const pilih = document.createElement('select');
            pilih.name = 'items[' + i + '][product_id]';
            pilih.required = true;
            pilih.className = 'flex-1 ' + kelasInput;
            const kosong = new Option('-- Pilih Menu --', '');
            kosong.className = 'bg-zinc-900';
            pilih.add(kosong);
            produk.forEach(function (p) {
                const o = new Option(p.nama + ' (stok ' + p.stok + ')', p.id);
                o.className = 'bg-zinc-900';
                pilih.add(o);
            });
            pilih.value = idProduk || '';

            const jumlah = document.createElement('input');
            jumlah.type = 'number';
            jumlah.name = 'items[' + i + '][qty]';
            jumlah.min = 1;
            jumlah.required = true;
            jumlah.value = qty || 1;
            jumlah.className = 'jumlah w-full sm:w-24 ' + kelasInput;

            const sub = document.createElement('p');
            sub.className = 'subtotal sm:w-32 sm:text-right text-sm text-zinc-300';
            sub.textContent = 'Rp 0';

            const hapus = document.createElement('button');
            hapus.type = 'button';
            hapus.title = 'Hapus baris';
            hapus.setAttribute('aria-label', 'Hapus baris');
            hapus.className = 'hapus-baris self-end sm:self-auto p-2 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 transition';
            hapus.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>';
            hapus.addEventListener('click', function () {
                baris.remove();
                perbarui();
            });

            pilih.addEventListener('change', perbarui);
            jumlah.addEventListener('input', perbarui);

            baris.append(pilih, jumlah, sub, hapus);
            wadah.appendChild(baris);
        }

        function perbarui() {
            const semua = wadah.querySelectorAll('.baris-menu');
            const terpilih = Array.from(semua)
                .map(function (b) { return b.querySelector('select').value; })
                .filter(function (v) { return v !== ''; });
            let total = 0;

            semua.forEach(function (b) {
                const pilih = b.querySelector('select');
                const jumlah = b.querySelector('.jumlah');
                const p = cari(pilih.value);
                const qty = Number(jumlah.value || 0);

                Array.from(pilih.options).forEach(function (o) {
                    o.disabled = o.value !== '' && o.value !== pilih.value && terpilih.includes(o.value);
                });

                if (p) { jumlah.max = p.stok; } else { jumlah.removeAttribute('max'); }

                const subtotal = p ? p.harga * qty : 0;
                b.querySelector('.subtotal').textContent = rupiah(subtotal);
                total += subtotal;

                b.querySelector('.hapus-baris').classList.toggle('invisible', semua.length === 1);
            });

            totalEl.textContent = rupiah(total);
            hitungan.textContent = semua.length + ' dari ' + MAKS + ' menu';

            const penuh = semua.length >= MAKS;
            tombolTambah.disabled = penuh;
            tombolTambah.classList.toggle('opacity-50', penuh);
            tombolTambah.classList.toggle('cursor-not-allowed', penuh);
        }

        tombolTambah.addEventListener('click', function () {
            if (wadah.querySelectorAll('.baris-menu').length < MAKS) {
                buatBaris('', 1);
                perbarui();
            }
        });

        awal.forEach(function (item) { buatBaris(item.product_id, item.qty); });
        perbarui();
    </script>
    @endif
</body>
</html>