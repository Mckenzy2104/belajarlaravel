<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Laporan Produk KedaiSanSan</title>
    <style>
        @page { margin: 40px 36px 70px 36px; }

        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #18181b; }

        .merek { font-size: 10px; letter-spacing: 3px; color: #b45309; text-transform: uppercase; }
        .judul { font-size: 22px; font-weight: bold; margin: 2px 0 0; }
        .cetak { text-align: right; color: #52525b; font-size: 10px; }
        .cetak b { color: #18181b; font-size: 11px; }
        .garis { border-top: 2px solid #18181b; margin: 10px 0 14px; }

        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #27272a; color: #ffffff; border: 1px solid #27272a; padding: 7px 5px; text-align: center; }
        table.data td { border: 1px solid #d4d4d8; padding: 7px 5px; }
        table.data tr { page-break-inside: avoid; }
        tr.selang td { background: #f4f4f5; }

        .tengah { text-align: center; }
        .kanan { text-align: right; }

        tfoot td { font-weight: bold; background: #f4f4f5; }
        tfoot td.emas { background: #fef3c7; }

        .footer { position: fixed; left: 0; right: 0; bottom: -45px; text-align: center;
                  color: #71717a; font-size: 10px; border-top: 1px solid #e4e4e7; padding-top: 6px; }
        .halaman:before { content: counter(page); }
    </style>
</head>
<body>

    <div class="footer">KedaiSanSan &bull; Halaman <span class="halaman"></span></div>

    <table width="100%">
        <tr>
            <td valign="bottom">
                <div class="merek">KedaiSanSan</div>
                <div class="judul">Laporan Produk</div>
            </td>
            <td class="cetak" valign="bottom">
                Dicetak<br>
                <b>{{ now()->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</b>
            </td>
        </tr>
    </table>
    <div class="garis"></div>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 23%;">Nama Menu</th>
                <th style="width: 17%;">Harga</th>
                <th style="width: 8%;">Stok</th>
                <th style="width: 46%;">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $p)
            <tr class="{{ $loop->even ? 'selang' : '' }}">
                <td class="tengah">{{ $loop->iteration }}</td>
                <td>{{ $p->nama_item }}</td>
                <td class="kanan">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                <td class="tengah">{{ $p->stok }}</td>
                <td>{{ $p->deskripsi }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="tengah">Belum ada data menu.</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="kanan">Total stok</td>
                <td class="tengah">{{ $products->sum('stok') }}</td>
                <td></td>
            </tr>
            <tr>
                <td colspan="3" class="kanan">Total nilai persediaan</td>
                <td colspan="2" class="emas">
                    Rp {{ number_format($products->sum(fn ($p) => $p->harga * $p->stok), 0, ',', '.') }}
                </td>
            </tr>
        </tfoot>
    </table>

</body>
</html>