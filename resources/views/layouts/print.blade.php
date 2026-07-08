<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk — {{ $sale->invoice_no }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Courier New', monospace; }
        body { background: #fff; }
        .receipt { width: 300px; margin: 0 auto; padding: 16px; }
        .receipt-header { text-align: center; border-bottom: 1px dashed #333; padding-bottom: 10px; margin-bottom: 10px; }
        .receipt-header h2 { font-size: 1rem; font-weight: bold; }
        .receipt-header p  { font-size: .75rem; color: #555; margin-top: 2px; }
        .receipt-info { font-size: .75rem; margin-bottom: 10px; }
        .receipt-info table { width: 100%; }
        .receipt-info td { padding: 1px 0; }
        .receipt-info td:last-child { text-align: right; }
        .receipt-items { width: 100%; border-collapse: collapse; font-size: .75rem; margin-bottom: 10px; }
        .receipt-items th { border-top: 1px dashed #333; border-bottom: 1px dashed #333; padding: 4px 0; text-align: left; }
        .receipt-items td { padding: 3px 0; vertical-align: top; }
        .receipt-items td:last-child { text-align: right; }
        .receipt-total { border-top: 1px dashed #333; padding-top: 8px; margin-bottom: 10px; font-size: .8rem; }
        .receipt-total table { width: 100%; }
        .receipt-total td { padding: 2px 0; }
        .receipt-total td:last-child { text-align: right; }
        .receipt-total .grand-total { font-weight: bold; font-size: .9rem; border-top: 1px solid #333; padding-top: 4px; margin-top: 2px; }
        .receipt-footer { text-align: center; font-size: .72rem; color: #555; border-top: 1px dashed #333; padding-top: 10px; }
        @media print {
            body { margin: 0; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
<div class="receipt">
    <div class="receipt-header">
        <h2>KASIR & GUDANG</h2>
        <p>Point of Sale System</p>
        <p style="font-size:.72rem; margin-top:6px;">================================</p>
        <p>STRUK PENJUALAN</p>
    </div>

    <div class="receipt-info">
        <table>
            <tr><td>No. Invoice</td><td>: {{ $sale->invoice_no }}</td></tr>
            <tr><td>Tanggal</td><td>: {{ $sale->date->format('d/m/Y H:i') }}</td></tr>
            <tr><td>Kasir</td><td>: {{ $sale->user->name }}</td></tr>
            <tr><td>Pelanggan</td><td>: {{ $sale->customer?->name ?? 'Umum' }}</td></tr>
        </table>
    </div>

    <table class="receipt-items">
        <thead>
            <tr>
                <th>Item</th>
                <th style="text-align:center">Qty</th>
                <th style="text-align:right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->details as $detail)
            <tr>
                <td>{{ $detail->product->name }}</td>
                <td style="text-align:center">{{ $detail->qty }}</td>
                <td style="text-align:right">{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td style="color:#666; font-size:.7rem" colspan="3">
                    {{ $detail->qty }} x {{ number_format($detail->price, 0, ',', '.') }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="receipt-total">
        <table>
            <tr><td>Subtotal</td><td>Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</td></tr>
            @if($sale->discount > 0)
            <tr><td>Diskon</td><td>- Rp {{ number_format($sale->discount, 0, ',', '.') }}</td></tr>
            @endif
            <tr class="grand-total"><td>TOTAL</td><td>Rp {{ number_format($sale->total, 0, ',', '.') }}</td></tr>
            <tr><td>{{ $sale->payment_method === 'cash' ? 'Tunai' : 'Transfer' }}</td>
                <td>Rp {{ number_format($sale->cash_received, 0, ',', '.') }}</td></tr>
            @if($sale->payment_method === 'cash')
            <tr><td>Kembalian</td><td>Rp {{ number_format($sale->change, 0, ',', '.') }}</td></tr>
            @endif
        </table>
    </div>

    <div class="receipt-footer">
        <p>Terima kasih atas kunjungan Anda!</p>
        <p style="margin-top:4px;">Barang yang sudah dibeli tidak dapat dikembalikan.</p>
    </div>
</div>

<div class="no-print" style="text-align:center; padding:20px; background:#f1f5f9;">
    <button onclick="window.print()" style="background:#4f46e5;color:#fff;border:none;padding:10px 24px;border-radius:8px;cursor:pointer;font-family:sans-serif;font-size:.9rem;">
        🖨️ Cetak Struk
    </button>
    <a href="{{ route('sales.index') }}" style="display:inline-block;margin-left:12px;background:#e2e8f0;color:#1e293b;padding:10px 24px;border-radius:8px;text-decoration:none;font-family:sans-serif;font-size:.9rem;">
        ← Kembali
    </a>
</div>

<script>
    // Auto print after page loads
    window.addEventListener('load', function() {
        setTimeout(function() { window.print(); }, 500);
    });
</script>
</body>
</html>
