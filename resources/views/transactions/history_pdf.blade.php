<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>History Transaksi Kedai SanSan</title>
    <style>
        @page { margin: 40px 36px 70px 36px; }

        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #18181b; }

        .merek { font-family: DejaVu Serif, serif; font-size: 12px; font-weight: bold; letter-spacing: 4px; color: #b45309; text-transform: uppercase; }
        .judul { font-size: 22px; font-weight: bold; margin: 2px 0 0; }
        .cetak { text-align: right; color: #52525b; font-size: 10px; }
        .cetak b { color: #18181b; font-size: 11px; }
        .garis { border-top: 2px solid #18181b; margin: 10px 0 14px; }

        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #27272a; color: #ffffff; border: 1px solid #27272a; padding: 7px 5px; text-align: center; }
        table.data td { border: 1px solid #d4d4d8; padding: 7px 5px; vertical-align: top; }
        table.data tr { page-break-inside: avoid; }
        tr.selang td { background: #f4f4f5; }

        .tengah { text-align: center; }
        .kanan { text-align: right; }
        .abu { color: #71717a; }

        table.ringkas { width: 100%; border-collapse: collapse; }
        table.ringkas td { border: 1px solid #d4d4d8; padding: 7px 8px; font-weight: bold; background: #f4f4f5; }
        table.ringkas td.emas { background: #fef3c7; text-align: right; }

        .footer { position: fixed; left: 0; right: 0; bottom: -45px; text-align: center;
                  color: #71717a; font-size: 10px; border-top: 1px solid #e4e4e7; padding-top: 6px; }
        .halaman:before { content: counter(page); }
    </style>
</head>
<body>

    <div class="footer">Kedai SanSan &bull; Halaman <span class="halaman"></span></div>

    <table width="100%">
        <tr>
            <td valign="bottom">
                <div class="merek">Kedai SanSan</div>
                <div class="judul">History Transaksi</div>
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
                <th style="width: 24%;">No Nota</th>
                <th style="width: 17%;">Waktu</th>
                <th style="width: 37%;">Menu</th>
                <th style="width: 16%;">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $t)
            <tr class="{{ $loop->even ? 'selang' : '' }}">
                <td class="tengah">{{ $loop->iteration }}</td>
                <td>{{ $t->no_nota }}</td>
                <td class="tengah">{{ $t->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
                <td>
                    @foreach ($t->details as $d)
                        <div>
                            {{ $d->product->nama_item }}
                            <span class="abu">x{{ $d->qty }} @ Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </td>
                <td class="kanan">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="tengah">Belum ada transaksi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <table width="100%" style="margin-top: 12px;">
        <tr>
            <td width="50%"></td>
            <td width="50%">
                <table class="ringkas">
                    <tr>
                        <td>Jumlah transaksi</td>
                        <td class="kanan">{{ $jumlahTransaksi }}</td>
                    </tr>
                    <tr>
                        <td>Total pendapatan</td>
                        <td class="emas">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

</body>
</html>