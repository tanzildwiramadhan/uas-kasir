<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk - {{ $sale->invoice_no }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Courier New', monospace; }
        body { background: #f0f0f0; display: flex; justify-content: center; padding: 20px; }
        .receipt { background: #fff; width: 300px; padding: 20px; }
        .receipt-header { text-align: center; margin-bottom: 12px; }
        .receipt-header h2 { font-size: 16px; font-weight: bold; }
        .receipt-header p { font-size: 11px; color: #555; }
        .divider { border-top: 1px dashed #999; margin: 10px 0; }
        .receipt-info { font-size: 11px; margin-bottom: 8px; }
        .receipt-info tr td { padding: 2px 0; }
        .receipt-info tr td:last-child { text-align: right; }
        .items-header { display: flex; font-size: 10px; font-weight: bold; padding-bottom: 4px; }
        .item-row { font-size: 11px; padding: 3px 0; }
        .item-name { font-size: 11px; }
        .item-detail { display: flex; justify-content: space-between; font-size: 11px; color: #555; padding-left: 8px; }
        .totals { font-size: 12px; }
        .totals tr td { padding: 2px 0; }
        .totals tr td:last-child { text-align: right; }
        .total-final { font-weight: bold; font-size: 14px; border-top: 1px solid #000; padding-top: 4px; margin-top: 4px; }
        .receipt-footer { text-align: center; font-size: 10px; color: #777; margin-top: 12px; }
        .btn-print { display: block; margin: 20px auto 0; padding: 8px 24px; background: #4f46e5; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; }
        @media print {
            body { background: none; padding: 0; }
            .receipt { box-shadow: none; }
            .btn-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="receipt-header">
            <h2>KASIR & GUDANG</h2>
            <p>Point of Sale System</p>
        </div>

        <div class="divider"></div>

        <table class="receipt-info" style="width:100%">
            <tr><td>No. Invoice</td><td>{{ $sale->invoice_no }}</td></tr>
            <tr><td>Tanggal</td><td>{{ \Carbon\Carbon::parse($sale->date)->format('d/m/Y') }}</td></tr>
            <tr><td>Kasir</td><td>{{ $sale->user->name }}</td></tr>
            <tr><td>Pelanggan</td><td>{{ $sale->customer ? $sale->customer->name : 'Umum' }}</td></tr>
            <tr><td>Bayar</td><td>
                @if($sale->payment_method === 'cash') Tunai
                @elseif($sale->payment_method === 'transfer') Transfer
                @else QRIS
                @endif
            </td></tr>
        </table>

        <div class="divider"></div>

        @foreach($sale->details as $detail)
        <div class="item-row">
            <div class="item-name">{{ $detail->product->name }}</div>
            <div class="item-detail">
                <span>{{ $detail->qty }} x Rp {{ number_format($detail->price, 0, ',', '.') }}</span>
                <span>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
            </div>
        </div>
        @endforeach

        <div class="divider"></div>

        <table class="totals" style="width:100%">
            <tr><td>Subtotal</td><td>Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</td></tr>
            @if($sale->discount > 0)
            <tr><td>Diskon</td><td>- Rp {{ number_format($sale->discount, 0, ',', '.') }}</td></tr>
            @endif
        </table>
        <div class="total-final" style="display:flex; justify-content:space-between;">
            <span>TOTAL</span>
            <span>Rp {{ number_format($sale->total, 0, ',', '.') }}</span>
        </div>
        <table class="totals" style="width:100%; margin-top:6px;">
            <tr><td>Tunai</td><td>Rp {{ number_format($sale->cash_received, 0, ',', '.') }}</td></tr>
            <tr><td>Kembalian</td><td>Rp {{ number_format($sale->change, 0, ',', '.') }}</td></tr>
        </table>

        @if($sale->notes)
        <div class="divider"></div>
        <div style="font-size:11px; color:#555;">Catatan: {{ $sale->notes }}</div>
        @endif

        <div class="divider"></div>
        <div class="receipt-footer">
            <p>Terima kasih atas kunjungan Anda!</p>
            <p>Barang yang sudah dibeli tidak dapat dikembalikan</p>
        </div>
    </div>

    <button class="btn-print" onclick="window.print()">🖨️ Cetak Struk</button>
</body>
</html>
