<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Produk - MyFlorist</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-zinc-950 text-zinc-100">

    {{-- Bar menu --}}
    <nav class="flex justify-between items-center bg-zinc-900 border-b border-zinc-800 px-4 sm:px-8 py-3">
        <span class="text-lg font-semibold text-amber-400">MyFlorist</span>
        <div class="flex items-center gap-3">
            <span class="text-sm text-zinc-400">{{ auth()->user()->name }}</span>
            <form action="/logout" method="POST" onsubmit="return confirm('Yakin ingin keluar?')">
                @csrf
                <button type="submit"
                    class="text-sm border border-red-900 text-red-300 hover:bg-red-950 px-3 py-1 rounded-lg transition">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 sm:px-8 py-8">
        <p class="text-xs tracking-[0.3em] text-amber-400 uppercase">Inventaris</p>
        <h1 class="text-3xl font-semibold mt-1">Daftar Produk</h1>
        <p class="text-sm text-zinc-400 mt-1 mb-6">Kelola persediaan produk toko bunga dengan mudah.</p>

        @if (session('success'))
            <div class="bg-emerald-950 border border-emerald-900 text-emerald-300 p-3 rounded-lg text-sm mb-6">
                {{ session('success') }}
            </div>
        @endif

        {{-- Kartu ringkasan --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-5">
                <p class="text-sm text-zinc-400">Total jenis produk</p>
                <p class="text-3xl font-semibold mt-1">{{ $products->count() }}</p>
            </div>
            <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-5">
                <p class="text-sm text-zinc-400">Total stok</p>
                <p class="text-3xl font-semibold mt-1">{{ $products->sum('stok') }}</p>
            </div>
            <div class="bg-zinc-900 border border-amber-400/30 rounded-2xl p-5">
                <p class="text-sm text-zinc-400">Total nilai persediaan</p>
                <p class="text-3xl font-semibold mt-1 text-amber-400">
                    Rp {{ number_format($products->sum(fn ($p) => $p->harga * $p->stok), 0, ',', '.') }}
                </p>
            </div>
        </div>

        {{-- Pencarian dan tombol --}}
        <div class="flex flex-col sm:flex-row gap-3 mb-4">
            <input type="text" id="search" placeholder="Cari nama produk..."
                class="flex-1 bg-zinc-900 border border-zinc-700 text-zinc-100 placeholder-zinc-500 px-3 py-2.5 rounded-lg focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400">
            <button type="button" onclick="openModal()"
                class="bg-amber-400 hover:bg-amber-300 text-zinc-950 font-semibold px-4 py-2.5 rounded-lg transition">
                + Tambah Item
            </button>
            <a href="/products/pdf"
                class="border border-zinc-700 hover:border-amber-400 hover:text-amber-400 text-zinc-300 px-4 py-2.5 rounded-lg text-center transition">
                Download PDF
            </a>
        </div>

        {{-- Tabel --}}
        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-zinc-400 border-b border-zinc-800">
                        <th class="px-4 py-3 font-medium">No</th>
                        <th class="px-4 py-3 font-medium">Nama Item</th>
                        <th class="px-4 py-3 font-medium">Harga</th>
                        <th class="px-4 py-3 font-medium">Stok</th>
                        <th class="px-4 py-3 font-medium">Deskripsi</th>
                        <th class="px-4 py-3 font-medium text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $p)
                    <tr class="baris border-b border-zinc-800 last:border-0 hover:bg-zinc-800/50"
                        data-nama="{{ mb_strtolower($p->nama_item) }}">
                        <td class="px-4 py-3 text-zinc-500">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3 font-medium">{{ $p->nama_item }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $p->stok }}</td>
                        <td class="px-4 py-3 text-zinc-400">{{ $p->deskripsi }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-center gap-2">
                                <button type="button" title="Edit" aria-label="Edit"
                                    onclick="openEditModal({{ $p->id }}, @js($p->nama_item), {{ $p->harga }}, {{ $p->stok }}, @js($p->deskripsi))"
                                    class="p-2 rounded-lg bg-amber-400/10 text-amber-400 hover:bg-amber-400/20 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                    </svg>
                                </button>

                                <form action="/products/{{ $p->id }}" method="POST"
                                    onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus" aria-label="Hapus"
                                        class="p-2 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-zinc-500">Belum ada produk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p class="text-sm text-zinc-500 mt-3">
            Menampilkan <span id="jumlah">{{ $products->count() }}</span> produk.
        </p>
    </main>

    {{-- Popup tambah --}}
    <div id="modal" class="hidden fixed inset-0 bg-black/70 items-center justify-center p-4">
        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 w-full max-w-md">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h2 class="text-lg font-semibold">Tambah Item</h2>
                    <p class="text-sm text-zinc-400">Masukkan informasi produk baru.</p>
                </div>
                <button type="button" onclick="closeModal()" class="text-2xl leading-none text-zinc-500 hover:text-zinc-300">&times;</button>
            </div>

            @if ($errors->any())
                <div class="bg-red-950 border border-red-900 text-red-300 p-2 rounded-lg mb-3 text-sm">
                    Data belum lengkap atau salah. Periksa lagi isian kamu.
                </div>
            @endif

            <form action="/products" method="POST" class="space-y-3">
                @csrf
                <label class="block text-sm font-medium text-zinc-300">Nama Produk</label>
                <input type="text" name="nama_item" value="{{ old('nama_item') }}" placeholder="Masukkan nama produk"
                    class="bg-zinc-950 border border-zinc-700 text-zinc-100 placeholder-zinc-500 p-2.5 w-full rounded-lg focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400">

                <label class="block text-sm font-medium text-zinc-300">Harga</label>
                <input type="number" name="harga" value="{{ old('harga') }}" placeholder="Masukkan harga"
                    class="bg-zinc-950 border border-zinc-700 text-zinc-100 placeholder-zinc-500 p-2.5 w-full rounded-lg focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400">

                <label class="block text-sm font-medium text-zinc-300">Stok</label>
                <input type="number" name="stok" value="{{ old('stok') }}" placeholder="Masukkan jumlah stok"
                    class="bg-zinc-950 border border-zinc-700 text-zinc-100 placeholder-zinc-500 p-2.5 w-full rounded-lg focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400">

                <label class="block text-sm font-medium text-zinc-300">Deskripsi</label>
                <textarea name="deskripsi" placeholder="Masukkan deskripsi produk"
                    class="bg-zinc-950 border border-zinc-700 text-zinc-100 placeholder-zinc-500 p-2.5 w-full rounded-lg focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400">{{ old('deskripsi') }}</textarea>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal()"
                        class="bg-zinc-800 hover:bg-zinc-700 text-zinc-200 px-4 py-2 rounded-lg transition">Batal</button>
                    <button type="submit"
                        class="bg-amber-400 hover:bg-amber-300 text-zinc-950 font-semibold px-4 py-2 rounded-lg transition">Simpan Item</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Popup edit --}}
    <div id="editModal" class="hidden fixed inset-0 bg-black/70 items-center justify-center p-4">
        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 w-full max-w-md">
            <div class="flex justify-between items-start mb-4">
                <h2 class="text-lg font-semibold">Edit Item</h2>
                <button type="button" onclick="closeEditModal()" class="text-2xl leading-none text-zinc-500 hover:text-zinc-300">&times;</button>
            </div>

            <form id="editForm" method="POST" class="space-y-3">
                @csrf
                @method('PUT')
                <label class="block text-sm font-medium text-zinc-300">Nama Produk</label>
                <input type="text" name="nama_item" id="edit_nama"
                    class="bg-zinc-950 border border-zinc-700 text-zinc-100 p-2.5 w-full rounded-lg focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400">

                <label class="block text-sm font-medium text-zinc-300">Harga</label>
                <input type="number" name="harga" id="edit_harga"
                    class="bg-zinc-950 border border-zinc-700 text-zinc-100 p-2.5 w-full rounded-lg focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400">

                <label class="block text-sm font-medium text-zinc-300">Stok</label>
                <input type="number" name="stok" id="edit_stok"
                    class="bg-zinc-950 border border-zinc-700 text-zinc-100 p-2.5 w-full rounded-lg focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400">

                <label class="block text-sm font-medium text-zinc-300">Deskripsi</label>
                <textarea name="deskripsi" id="edit_deskripsi"
                    class="bg-zinc-950 border border-zinc-700 text-zinc-100 p-2.5 w-full rounded-lg focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400"></textarea>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeEditModal()"
                        class="bg-zinc-800 hover:bg-zinc-700 text-zinc-200 px-4 py-2 rounded-lg transition">Batal</button>
                    <button type="submit"
                        class="bg-amber-400 hover:bg-amber-300 text-zinc-950 font-semibold px-4 py-2 rounded-lg transition">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('modal');
        function openModal() { modal.classList.remove('hidden'); modal.classList.add('flex'); }
        function closeModal() { modal.classList.add('hidden'); modal.classList.remove('flex'); }

        const editModal = document.getElementById('editModal');
        function openEditModal(id, nama, harga, stok, deskripsi) {
            document.getElementById('editForm').action = '/products/' + id;
            document.getElementById('edit_nama').value = nama;
            document.getElementById('edit_harga').value = harga;
            document.getElementById('edit_stok').value = stok;
            document.getElementById('edit_deskripsi').value = deskripsi ?? '';
            editModal.classList.remove('hidden');
            editModal.classList.add('flex');
        }
        function closeEditModal() {
            editModal.classList.add('hidden');
            editModal.classList.remove('flex');
        }

        document.getElementById('search').addEventListener('input', function () {
            const kata = this.value.toLowerCase();
            let tampil = 0;
            document.querySelectorAll('.baris').forEach(function (tr) {
                const cocok = tr.dataset.nama.includes(kata);
                tr.classList.toggle('hidden', !cocok);
                if (cocok) tampil++;
            });
            document.getElementById('jumlah').textContent = tampil;
        });

        @if ($errors->any())
            openModal();
        @endif
    </script>
</body>
</html>