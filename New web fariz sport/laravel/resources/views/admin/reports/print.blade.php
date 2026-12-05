<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - Farriz Sport</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; line-height: 1.5; }
        .container { max-width: 100%; margin: 0 auto; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 24px; text-transform: uppercase; }
        .header p { margin: 5px 0 0; color: #666; }
        .summary { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .summary-box { border: 1px solid #ddd; padding: 15px; width: 30%; text-align: center; }
        .summary-box h3 { margin: 0 0 10px; font-size: 14px; color: #666; }
        .summary-box p { margin: 0; font-size: 18px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f5f5f5; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        @media print {
            body { font-size: 11pt; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="container">
        <div class="header">
            <h1>Laporan Penjualan - Farriz Sport</h1>
            <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
        </div>

        <div class="summary">
            <div class="summary-box">
                <h3>Total Pendapatan</h3>
                <p>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="summary-box">
                <h3>Total Pesanan Sukses</h3>
                <p>{{ number_format($totalOrders, 0, ',', '.') }}</p>
            </div>
            <div class="summary-box">
                <h3>Rata-rata Nilai Pesanan</h3>
                <p>Rp {{ $totalOrders > 0 ? number_format($totalRevenue / $totalOrders, 0, ',', '.') : '0' }}</p>
            </div>
        </div>

        <h2>Top 10 Produk Terlaris</h2>
        <table>
            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th width="55%">Nama Produk</th>
                    <th width="15%" class="text-center">Terjual</th>
                    <th width="25%" class="text-right">Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topProducts as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->product_name }}</td>
                    <td class="text-center">{{ $item->total_sold }}</td>
                    <td class="text-right">Rp {{ number_format($item->revenue, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada data produk terjual.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <h2>Rincian Pesanan</h2>
        <table>
            <thead>
                <tr>
                    <th width="15%">Order ID</th>
                    <th width="20%">Tanggal</th>
                    <th width="25%">Pelanggan</th>
                    <th width="15%" class="text-center">Status</th>
                    <th width="25%" class="text-right">Total (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $order->user->name ?? ($order->shipping_address['recipient_name'] ?? '-') }}</td>
                    <td class="text-center">{{ strtoupper($order->status) }}</td>
                    <td class="text-right">{{ number_format($order->total, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data pesanan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 50px; text-align: right;">
            <p>Dicetak pada: {{ now()->format('d M Y, H:i:s') }}</p>
        </div>
        
        <div class="no-print" style="margin-top: 30px; text-align: center;">
            <button onclick="window.print()" style="padding: 10px 20px; font-size: 16px; cursor: pointer;">Cetak Laporan</button>
            <button onclick="window.close()" style="padding: 10px 20px; font-size: 16px; cursor: pointer; margin-left: 10px;">Tutup Tab</button>
        </div>
    </div>
</body>
</html>
