<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        table, th, td { border: 1px solid black; padding: 5px; }
        h2, p { text-align: center; margin: 0; }
    </style>
</head>
<body>
    <h2>Laporan Keuangan Toko</h2>
    <p>{{ $tanggal_mulai }} s/d {{ $tanggal_selesai }}</p>

    <table>
        <tr>
            <th>Pemasukan</th>
            <th>Pengeluaran</th>
            <th>Laba / Rugi</th>
        </tr>
        <tr>
            <td>Rp {{ number_format($pemasukan, 0, ',', '.') }}</td>
            <td>Rp {{ number_format($pengeluaran, 0, ',', '.') }}</td>
            <td>Rp {{ number_format($labaRugi, 0, ',', '.') }}</td>
        </tr>
    </table>

    <h4>Detail Transaksi</h4>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nama Customer</th>
                <th>Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $o)
            <tr>
                <td>{{ $o->created_at->format('Y-m-d H:i') }}</td>
                 <td>{{ $o->user->name ?? '-' }}</td>
                <td>Rp {{ number_format($o->total_price, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    
</body>
</html>
