<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk #{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        body { 
            font-family: 'Courier New', monospace; 
            width: 280px; 
            margin: 0 auto; 
            padding: 10px; 
            font-size: 12px; 
            line-height: 1.4;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .dashed { border-top: 1px dashed #000; margin: 8px 0; }
        .bold { font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 2px 0; }
        .small { font-size: 10px; }
    </style>
</head>
<body onload="window.print()">
    <div class="text-center bold">
        <h3 style="margin:5px 0; font-size:14px;">WARUNG NASGOR ALE</h3>
        <p style="margin:5px 0;">Jl. Raya Gang Sempit No.99<br>Telp: 0812-3456-7890</p>
        <p>===============================</p>
    </div>

    <p class="bold">STRUK PEMBELIAN<br>
       No: {{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</p>

    <p>
        Tanggal : {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m/Y H:i') }}<br>
        Kasir   : {{ $transaction->user->name }}
    </p>

    <div class="dashed"></div>

    @foreach($transaction->items as $item)
    <div style="margin-bottom:8px;">
        <div class="bold">{{ $item->product->name }}</div>
        <div style="display:flex; justify-content:space-between;">
            <span>{{ $item->quantity }} x {{ number_format($item->price_at_sale) }}</span>
            <span>Rp {{ number_format($item->subtotal) }}</span>
        </div>
    </div>
    @endforeach

    <div class="dashed"></div>

    <table>
        <tr>
            <td class="bold">Total</td>
            <td class="text-right bold">Rp {{ number_format($transaction->total_amount) }}</td>
        </tr>
        <tr>
            <td>Dibayar</td>
            <td class="text-right">Rp {{ number_format($transaction->paid_amount) }}</td>
        </tr>
        <tr>
            <td class="bold">Kembalian</td>
            <td class="text-right bold">Rp {{ number_format($transaction->change_amount) }}</td>
        </tr>
    </table>

    <div class="dashed"></div>

    <div class="text-center small">
        <p>~~~ TERIMA KASIH ~~~<br>
           Telah belanja di Warung Nasgor Ale<br>
           Barang yang sudah dibeli tidak dapat<br>
           ditukar atau dikembalikan</p>
        <p>Powered by KasirOnline v1.0</p>
    </div>

    <script>
        window.print();
        // Optional: kembali ke POS setelah print
        // setTimeout(() => window.close(), 500);
    </script>
</body>
</html>