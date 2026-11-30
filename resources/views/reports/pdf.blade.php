<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Inventory {{ $monthLabel }}</title>
    <style>
        @page { margin: 28px 32px; }
        body { font-family: DejaVu Sans, sans-serif; color: #202a35; font-size: 10px; }
        h1 { margin: 0; font-size: 19px; }
        h2 { margin: 20px 0 8px; font-size: 13px; color: #087f78; }
        h3 { margin: 8px 0; font-size: 10px; }
        .sub { color: #64748b; margin-top: 5px; }
        .top { border-bottom: 2px solid #0f766e; padding-bottom: 12px; }
        .summary { width: 100%; margin-top: 14px; border-collapse: separate; border-spacing: 6px; }
        .summary td { background: #f1f5f9; padding: 10px; width: 33.33%; }
        .summary strong { display: block; font-size: 15px; margin-top: 5px; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 5px; }
        .data th { background: #e6f4f2; text-align: left; color: #164e4a; }
        .data th, .data td { border: 1px solid #dbe3e8; padding: 6px 7px; }
        .right { text-align: right; }
        .muted { color: #64748b; }
        .two { width: 100%; }
        .two td { width: 50%; vertical-align: top; }
        .footer { margin-top: 22px; color: #94a3b8; font-size: 8px; }
    </style>
</head>
<body>
    <div class="top">
        <h1>Laporan Inventory Kerupuk Alis Curwangi</h1>
        <div class="sub">Periode {{ $monthLabel }} · 1 {{ $start->translatedFormat('F Y') }} – {{ $end->translatedFormat('d F Y') }}</div>
    </div>

    <table class="summary">
        <tr>
            <td>Total Produksi<strong>{{ number_format($report['production']['total'], 2, ',', '.') }} Kg</strong></td>
            <td>Total Distribusi<strong>{{ number_format($report['distribution']['total'], 2, ',', '.') }} Kg</strong></td>
            <td>Kegiatan Produksi<strong>{{ number_format($report['production']['count'], 0, ',', '.') }}</strong></td>
        </tr>
    </table>

    <h2>1. Ringkasan Persediaan</h2>
    <table class="two"><tr>
        <td>
            <h3>Persediaan Bahan Baku</h3>
            <table class="data"><thead><tr><th>Bahan Baku</th><th class="right">Stok Akhir</th></tr></thead><tbody>
            @forelse($report['rawMaterials'] as $item)<tr><td>{{ $item->name }}</td><td class="right">{{ number_format($item->stock_at_period_end, 2, ',', '.') }} {{ $item->unit }}</td></tr>@empty<tr><td colspan="2" class="muted">Tidak ada data.</td></tr>@endforelse
            </tbody></table>
        </td>
        <td>
            <h3>Persediaan Produk Jadi</h3>
            <table class="data"><thead><tr><th>Produk</th><th class="right">Stok Akhir</th></tr></thead><tbody>
            @forelse($report['products'] as $item)<tr><td>{{ $item->name }}</td><td class="right">{{ number_format($item->stock_at_period_end, 2, ',', '.') }} Kg</td></tr>@empty<tr><td colspan="2" class="muted">Tidak ada data.</td></tr>@endforelse
            </tbody></table>
        </td>
    </tr></table>

    <h2>2. Hasil Produksi</h2>
    <table class="data"><tr><th>Keterangan</th><th class="right">Jumlah</th></tr>
        <tr><td>Total Produksi</td><td class="right">{{ number_format($report['production']['total'], 2, ',', '.') }} Kg</td></tr>
        <tr><td>Lolos QC</td><td class="right">{{ number_format($report['production']['passed'], 2, ',', '.') }} Kg</td></tr>
        <tr><td>Tidak Lolos QC</td><td class="right">{{ number_format($report['production']['failed'], 2, ',', '.') }} Kg</td></tr>
    </table>

    <h2>3. Distribusi</h2>
    <table class="data"><tr><th>Produk</th><th class="right">Jumlah</th></tr>
        @forelse($report['distribution']['items'] as $item)<tr><td>{{ $item['name'] }}</td><td class="right">{{ number_format($item['quantity'], 2, ',', '.') }} Kg</td></tr>@empty<tr><td colspan="2" class="muted">Tidak ada distribusi pada periode ini.</td></tr>@endforelse
        <tr><th>Total</th><th class="right">{{ number_format($report['distribution']['total'], 2, ',', '.') }} Kg</th></tr>
    </table>

    <h2>4. Kerusakan</h2>
    <table class="two"><tr>
        <td><h3>Bahan Baku Rusak</h3><table class="data"><tr><th>Bahan Baku</th><th class="right">Jumlah</th></tr>
            @forelse($report['damages']['rawItems'] as $item)<tr><td>{{ $item['name'] }}</td><td class="right">{{ number_format($item['quantity'], 2, ',', '.') }} {{ $item['unit'] }}</td></tr>@empty<tr><td colspan="2" class="muted">Tidak ada.</td></tr>@endforelse
        </table></td>
        <td><h3>Produk Jadi Rusak</h3><table class="data"><tr><th>Produk</th><th class="right">Jumlah</th></tr>
            @forelse($report['damages']['productItems'] as $item)<tr><td>{{ $item['name'] }}</td><td class="right">{{ number_format($item['quantity'], 2, ',', '.') }} Kg</td></tr>@empty<tr><td colspan="2" class="muted">Tidak ada.</td></tr>@endforelse
        </table></td>
    </tr></table>

    <div class="footer">Stok akhir dihitung dari stok saat ini yang disesuaikan dengan transaksi setelah akhir bulan yang dipilih.</div>
</body>
</html>
