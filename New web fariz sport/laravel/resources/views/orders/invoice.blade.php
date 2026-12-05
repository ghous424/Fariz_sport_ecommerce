<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $order->order_number }}</title>
    @vite(['resources/css/app.css'])
    <style>
        body { background-color: #fff; color: #000; padding: 40px; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0, 0, 0, 0.15); font-size: 14px; line-height: 24px; font-family: 'Inter', sans-serif; }
        .invoice-box table { width: 100%; line-height: inherit; text-align: left; border-collapse: collapse; }
        .invoice-box table td { padding: 5px; vertical-align: top; }
        .invoice-box table tr td:nth-child(2) { text-align: right; }
        .invoice-box table tr.top table td { padding-bottom: 20px; }
        .invoice-box table tr.top table td.title { font-size: 32px; font-weight: bold; color: #000; }
        .invoice-box table tr.information table td { padding-bottom: 40px; }
        .invoice-box table tr.heading td { background: #eee; border-bottom: 1px solid #ddd; font-weight: bold; }
        .invoice-box table tr.details td { padding-bottom: 20px; }
        .invoice-box table tr.item td { border-bottom: 1px solid #eee; }
        .invoice-box table tr.item.last td { border-bottom: none; }
        .invoice-box table tr.total td:nth-child(2) { border-top: 2px solid #eee; font-weight: bold; }
        @media print { body { padding: 0; } .invoice-box { box-shadow: none; border: none; } .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">

    <div class="mb-4 text-center no-print">
        <button onclick="window.print()" class="px-4 py-2 bg-yellow-500 text-black font-bold rounded">Cetak Invoice</button>
        <button onclick="window.close()" class="px-4 py-2 bg-gray-200 text-black font-bold rounded ml-2">Tutup</button>
    </div>

    <div class="invoice-box">
        <table cellpadding="0" cellspacing="0">
            <tr class="top">
                <td colspan="2">
                    <table>
                        <tr>
                            <td class="title">
                                FARRIZ SPORT
                            </td>
                            <td>
                                <strong>Invoice #:</strong> {{ $order->order_number }}<br>
                                <strong>Tanggal:</strong> {{ $order->created_at->format('d M Y') }}<br>
                                <strong>Status:</strong> {{ strtoupper($order->status) }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr class="information">
                <td colspan="2">
                    <table>
                        <tr>
                            <td>
                                <strong>Dari:</strong><br>
                                Farriz Sport Official<br>
                                Jl. Olahraga No. 1, Jakarta<br>
                                cs@farrizsport.com
                            </td>
                            <td>
                                <strong>Kepada:</strong><br>
                                @if($order->address)
                                    {{ $order->address->recipient_name }}<br>
                                    {{ $order->address->phone }}<br>
                                    {{ $order->address->full_address }}<br>
                                    {{ $order->address->city }}, {{ $order->address->province }} {{ $order->address->postal_code }}
                                @else
                                    <span style="color: #999; font-style: italic;">Alamat pengiriman tidak tersedia.</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr class="heading">
                <td>Produk</td>
                <td>Subtotal</td>
            </tr>

            @foreach($order->items as $item)
            <tr class="item {{ $loop->last ? 'last' : '' }}">
                <td>
                    {{ $item->product_name }}
                    @if($item->variant_name) <br><small>Varian: {{ $item->variant_name }}</small> @endif
                    <br><small>{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</small>
                </td>
                <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach

            <tr class="total">
                <td></td>
                <td>Total Barang: Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
            </tr>
            @if($order->discount > 0)
            <tr class="total">
                <td></td>
                <td style="color:red">Diskon: - Rp {{ number_format($order->discount, 0, ',', '.') }}</td>
            </tr>
            @endif
            <tr class="total">
                <td></td>
                <td>Ongkir ({{ strtoupper($order->shipping_courier) }}): Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</td>
            </tr>
            <tr class="total">
                <td></td>
                <td style="font-size: 18px; padding-top:10px;">Total Tagihan: Rp {{ number_format($order->total, 0, ',', '.') }}</td>
            </tr>
        </table>
        
        <div style="margin-top: 50px; text-align: center; color: #666; font-size: 12px;">
            <p>Terima kasih telah berbelanja di Farriz Sport.</p>
            <p>Ini adalah bukti pembayaran yang sah.</p>
        </div>
    </div>
</body>
</html>
