
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Menu - Kedai SanSan</title>
    @vite(['resources/css/app.css'])
</head>

<body class="min-h-screen bg-zinc-950 text-zinc-100">

    {{-- Bar menu --}}
    @include('partials.nav')

    <main class="max-w-6xl mx-auto px-4 sm:px-8 py-8">

        <p class="text-xs tracking-[0.3em] text-amber-400 uppercase">
            Menu dan Stok
        </p>

        <h1 class="text-3xl font-semibold mt-1">Daftar Menu</h1>

        <p class="text-sm text-zinc-400 mt-1 mb-6">
            Kelola persediaan makanan dan minuman.
        </p>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="bg-emerald-950 border border-emerald-900 text-emerald-300 p-3 rounded-lg text-sm mb-6">
                {{ session('success') }}
            </div>
        @endif

        {{-- Ringkasan --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">

            <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-5">
                <p class="text-sm text-zinc-400">Total jenis menu</p>
                <p class="text-3xl font-semibold mt-1">
                    {{ $products->count() }}
                </p>
            </div>

            <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-5">
                <p class="text-sm text-zinc-400">Total stok</p>
                <p class="text-3xl font-semibold mt-1">
                    {{ $products->sum('stok') }}
                </p>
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

            <input
                type="text"
                id="search"
                placeholder="Cari nama menu..."
                class="flex-1 bg-zinc-900 border border-zinc-700 text-zinc-100 placeholder-zinc-500 px-3 py-2.5 rounded-lg focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400"
            >

            <select
                id="filterKategori"
                class="bg-zinc-900 border border-zinc-700 text-zinc-100 px-3 py-2.5 rounded-lg focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400"
            >
                <option value="" class="bg-zinc-900">Semua kategori</option>

                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" class="bg-zinc-900">
                        {{ $c->nama }}
                    </option>
                @endforeach

                <option value="none" class="bg-zinc-900">
                    Tanpa kategori
                </option>
            </select>

            <button
                type="button"
                onclick="openModal()"
                class="bg-amber-400 hover:bg-amber-300 text-zinc-950 font-semibold px-4 py-2.5 rounded-lg transition"
            >
                + Tambah Menu
            </button>

            <a
                href="/products/pdf"
                class="border border-zinc-700 hover:border-amber-400 hover:text-amber-400 text-zinc-300 px-4 py-2.5 rounded-lg text-center transition"
            >
                Download PDF
            </a>

        </div>

        {{-- Tabel --}}
        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl overflow-x-auto">

            <table class="w-full text-sm">

                <thead>
                    <tr class="text-left text-zinc-400 border-b border-zinc-800">
                        <th class="px-4 py-3 font-medium">No</th>
                        <th class="px-4 py-3 font-medium">Nama Menu</th>
                        <th class="px-4 py-3 font-medium">Harga</th>
                        <th class="px-4 py-3 font-medium">Stok</th>
                        <th class="px-4 py-3 font-medium">Deskripsi</th>
                        <th class="px-4 py-3 font-medium text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($products as $p)

                        <tr
                            class="baris border-b border-zinc-800 last:border-0 hover:bg-zinc-800/50"
                            data-nama="{{ mb_strtolower($p->nama_item) }}"
                            data-kategori="{{ $p->category_id ?? '' }}"
                        >

                            <td class="px-4 py-3 text-zinc-500">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-4 py-3">
                                <span class="font-medium">
                                    {{ $p->nama_item }}
                                </span>

                                @if ($p->category)
                                    <span class="block mt-1 w-fit text-xs text-zinc-300 border border-zinc-700 rounded-full px-2 py-0.5">
                                        {{ $p->category->nama }}
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-3">
                                Rp {{ number_format($p->harga, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $p->stok }}

                                @if ($p->stok == 0)
                                    <span class="ml-1 text-xs bg-red-950 text-red-300 border border-red-900 rounded-full px-2 py-0.5">
                                        Habis
                                    </span>
                                @elseif ($p->stok < 5)
                                    <span class="ml-1 text-xs bg-red-950 text-red-300 border border-red-900 rounded-full px-2 py-0.5">
                                        Menipis
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-3 text-zinc-400">
                                {{ $p->deskripsi }}
                            </td>

                            <td class="px-4 py-3">
                                <div class="flex justify-center gap-2">

                                    {{-- Edit --}}
                                    <button
                                        type="button"
                                        title="Edit"
                                        aria-label="Edit"
                                        onclick="openEditModal(
                                            {{ $p->id }},
                                            @js($p->nama_item),
                                            {{ $p->harga }},
                                            {{ $p->stok }},
                                            @js($p->deskripsi),
                                            @js($p->category_id)
                                        )"
                                        class="p-2 rounded-lg bg-amber-400/10 text-amber-400 hover:bg-amber-400/20 transition"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                        </svg>
                                    </button>

                                    {{-- Hapus --}}
                                    <form
                                        action="/products/{{ $p->id }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus produk ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            title="Hapus"
                                            aria-label="Hapus"
                                            class="p-2 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 transition"
                                        >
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
                            <td colspan="6" class="px-4 py-8 text-center text-zinc-500">
                                Belum ada menu.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <p class="text-sm text-zinc-500 mt-3">
            Menampilkan <span id="jumlah">{{ $products->count() }}</span> menu.
        </p>

    </main>

    {{-- Modal Tambah --}}
    <div id="modal" class="hidden fixed inset-0 bg-black/70 items-center justify-center p-4 z-50">

        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 w-full max-w-md max-h-full overflow-y-auto">

            <div class="flex justify-between items-start mb-4">
                <div>
                    <h2 class="text-lg font-semibold">Tambah Menu</h2>
                    <p class="text-sm text-zinc-400">
                        Masukkan informasi menu baru.
                    </p>
                </div>

                <button type="button" onclick="closeModal()" class="text-2xl leading-none text-zinc-500 hover:text-zinc-300">
                    &times;
                </button>
            </div>

            <form action="/products" method="POST" class="space-y-3">
                @csrf

                {{-- Nama Menu --}}
                <div>
                    <label class="block text-sm font-medium text-zinc-300 mb-1">
                        Nama Menu
                    </label>

                    <input
                        type="text"
                        name="nama_item"
                        value="{{ old('nama_item') }}"
                        placeholder="Masukkan nama produk"
                        class="bg-zinc-950 border {{ $errors->has('nama_item') && !$errors->getBag('update')->any() ? 'border-red-500' : 'border-zinc-700' }} text-zinc-100 placeholder-zinc-500 p-2.5 w-full rounded-lg focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400"
                    >

                    @error('nama_item')
                        @if (!$errors->getBag('update')->any())
                            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                        @endif
                    @enderror
                </div>

                {{-- Kategori --}}
                <div>
                    <label class="block text-sm font-medium text-zinc-300 mb-1">
                        Kategori
                    </label>

                    <select
                        name="category_id"
                        class="bg-zinc-950 border border-zinc-700 text-zinc-100 p-2.5 w-full rounded-lg focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400"
                    >
                        <option value="">Tanpa kategori</option>

                        @foreach ($categories as $c)
                            <option
                                value="{{ $c->id }}"
                                @selected(old('category_id') == $c->id)
                            >
                                {{ $c->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Harga --}}
                <div>
                    <label class="block text-sm font-medium text-zinc-300 mb-1">
                        Harga
                    </label>

                    <input
                        type="number"
                        name="harga"
                        value="{{ old('harga') }}"
                        placeholder="Masukkan harga"
                        class="bg-zinc-950 border border-zinc-700 text-zinc-100 p-2.5 w-full rounded-lg"
                    >

                    @error('harga')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Stok --}}
                <div>
                    <label class="block text-sm font-medium text-zinc-300 mb-1">
                        Stok
                    </label>

                    <input
                        type="number"
                        name="stok"
                        value="{{ old('stok') }}"
                        placeholder="Masukkan jumlah stok"
                        class="bg-zinc-950 border border-zinc-700 text-zinc-100 p-2.5 w-full rounded-lg"
                    >

                    @error('stok')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-sm font-medium text-zinc-300 mb-1">
                        Deskripsi
                    </label>

                    <textarea
                        name="deskripsi"
                        placeholder="Masukkan deskripsi produk"
                        class="bg-zinc-950 border border-zinc-700 text-zinc-100 p-2.5 w-full rounded-lg"
                    >{{ old('deskripsi') }}</textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button
                        type="button"
                        onclick="closeModal()"
                        class="bg-zinc-800 hover:bg-zinc-700 text-zinc-200 px-4 py-2 rounded-lg"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="bg-amber-400 hover:bg-amber-300 text-zinc-950 font-semibold px-4 py-2 rounded-lg"
                    >
                        Simpan Menu
                    </button>
                </div>

            </form>
        </div>
    </div>

    {{-- Modal Edit --}}
    <div id="editModal" class="hidden fixed inset-0 bg-black/70 items-center justify-center p-4 z-50">

        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 w-full max-w-md max-h-full overflow-y-auto">

            <div class="flex justify-between items-start mb-4">
                <h2 class="text-lg font-semibold">Edit Menu</h2>

                <button type="button" onclick="closeEditModal()" class="text-2xl leading-none text-zinc-500 hover:text-zinc-300">
                    &times;
                </button>
            </div>

            <form id="editForm" method="POST" class="space-y-3">
                @csrf
                @method('PUT')

                <input type="hidden" name="edit_id" id="edit_id" value="{{ old('edit_id') }}">

                {{-- Nama Menu --}}
                <div>
                    <label class="block text-sm font-medium text-zinc-300 mb-1">
                        Nama Menu
                    </label>

                    <input
                        type="text"
                        name="nama_item"
                        id="edit_nama"
                        value="{{ old('edit_id') ? old('nama_item') : '' }}"
                        class="bg-zinc-950 border {{ $errors->update->has('nama_item') ? 'border-red-500' : 'border-zinc-700' }} text-zinc-100 p-2.5 w-full rounded-lg"
                    >

                    @error('nama_item', 'update')
                        <p class="pesan-error text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kategori --}}
                <div>
                    <label class="block text-sm font-medium text-zinc-300 mb-1">
                        Kategori
                    </label>

                    <select
                        name="category_id"
                        id="edit_kategori"
                        class="bg-zinc-950 border border-zinc-700 text-zinc-100 p-2.5 w-full rounded-lg"
                    >
                        <option value="">Tanpa kategori</option>

                        @foreach ($categories as $c)
                            <option
                                value="{{ $c->id }}"
                                @selected(old('edit_id') && old('category_id') == $c->id)
                            >
                                {{ $c->nama }}
                            </option>
                        @endforeach
                    </select>

                    @error('category_id', 'update')
                        <p class="pesan-error text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Harga --}}
                <div>
                    <label class="block text-sm font-medium text-zinc-300 mb-1">
                        Harga
                    </label>

                    <input
                        type="number"
                        name="harga"
                        id="edit_harga"
                        value="{{ old('edit_id') ? old('harga') : '' }}"
                        class="bg-zinc-950 border border-zinc-700 text-zinc-100 p-2.5 w-full rounded-lg"
                    >

                    @error('harga', 'update')
                        <p class="pesan-error text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Stok --}}
                <div>
                    <label class="block text-sm font-medium text-zinc-300 mb-1">
                        Stok
                    </label>

                    <input
                        type="number"
                        name="stok"
                        id="edit_stok"
                        value="{{ old('edit_id') ? old('stok') : '' }}"
                        class="bg-zinc-950 border border-zinc-700 text-zinc-100 p-2.5 w-full rounded-lg"
                    >

                    @error('stok', 'update')
                        <p class="pesan-error text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-sm font-medium text-zinc-300 mb-1">
                        Deskripsi
                    </label>

                    <textarea
                        name="deskripsi"
                        id="edit_deskripsi"
                        class="bg-zinc-950 border border-zinc-700 text-zinc-100 p-2.5 w-full rounded-lg"
                    >{{ old('edit_id') ? old('deskripsi') : '' }}</textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">

                    <button
                        type="button"
                        onclick="closeEditModal()"
                        class="bg-zinc-800 hover:bg-zinc-700 text-zinc-200 px-4 py-2 rounded-lg"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="bg-amber-400 hover:bg-amber-300 text-zinc-950 font-semibold px-4 py-2 rounded-lg"
                    >
                        Simpan Perubahan
                    </button>

                </div>

            </form>
        </div>
    </div>

    {{-- JavaScript --}}
    <script>

        const modal = document.getElementById('modal');
        const editModal = document.getElementById('editModal');

        // Modal tambah
        function openModal() {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Modal edit
        function bersihkanErrorEdit() {
            editModal.querySelectorAll('.pesan-error').forEach(function (e) {
                e.remove();
            });

            editModal.querySelectorAll('.border-red-500').forEach(function (e) {
                e.classList.replace('border-red-500', 'border-zinc-700');
            });
        }

        function openEditModal(id, nama, harga, stok, deskripsi, kategori) {

            bersihkanErrorEdit();

            document.getElementById('editForm').action = '/products/' + id;

            document.getElementById('edit_id').value = id;
            document.getElementById('edit_nama').value = nama;
            document.getElementById('edit_harga').value = harga;
            document.getElementById('edit_stok').value = stok;
            document.getElementById('edit_deskripsi').value = deskripsi ?? '';
            document.getElementById('edit_kategori').value = kategori ?? '';

            editModal.classList.remove('hidden');
            editModal.classList.add('flex');
        }

        function closeEditModal() {
            editModal.classList.add('hidden');
            editModal.classList.remove('flex');
        }

        // Pencarian dan filter kategori
        const kolomCari = document.getElementById('search');
        const kolomKategori = document.getElementById('filterKategori');

        function saring() {

            const kata = kolomCari.value.toLowerCase();
            const kategori = kolomKategori.value;

            let tampil = 0;

            document.querySelectorAll('.baris').forEach(function (tr) {

                const cocokNama = tr.dataset.nama.includes(kata);

                const cocokKategori = kategori === ''
                    || (kategori === 'none'
                        ? tr.dataset.kategori === ''
                        : tr.dataset.kategori === kategori);

                const tampilkan = cocokNama && cocokKategori;

                tr.classList.toggle('hidden', !tampilkan);

                if (tampilkan) {
                    tampil++;
                }

            });

            document.getElementById('jumlah').textContent = tampil;
        }

        kolomCari.addEventListener('input', saring);
        kolomKategori.addEventListener('change', saring);

        // Membuka kembali modal ketika validasi tambah gagal
        @if ($errors->any() && !$errors->getBag('update')->any())
            openModal();
        @endif

        // Membuka kembali modal ketika validasi edit gagal
        @if ($errors->getBag('update')->any())
            document.getElementById('editForm').action =
                '/products/{{ old('edit_id') }}';

            editModal.classList.remove('hidden');
            editModal.classList.add('flex');
        @endif

    </script>

</body>
</html>
