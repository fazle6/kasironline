<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk #{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        body {font-family:'Courier New',monospace;width:280px;margin:20px auto;font-size:12px;line-height:1.4}
        .c {text-align:center}
        .b {font-weight:bold}
        .f {display:flex;justify-content:space-between}
        .d {border-top:1px dashed #000;margin:12px 0}
        .qr {width:140px;height:140px;margin:10px auto;display:block}
        .box {background:#f0fff8;border:2px dashed #00aa00;padding:10px;border-radius:8px;margin-top:10px;text-align:center}
    </style>
</head>
<body onload="window.print()">

<div class="c b">WARUNG NASGOR ALE</div>
<div class="c">Jl. Raya Gang Sempit No.99<br>Telp: 0812-3456-7890</div>
<div class="c">===============================</div>

<div class="c b">STRUK #{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</div>
<div class="c">{{ now()->format('d/m/Y H:i') }} | Kasir: {{ auth()->user()->name ?? 'Admin' }}</div>

<div class="d"></div>

{{-- LOOP SEMUA ITEM --}}
@foreach($transaction->items as $item)
    {{-- PRODUK FISIK --}}
    @if($item->product)
        <div class="b">{{ $item->product->name }}</div>
        <div class="f">
            <span>{{ $item->quantity }} x {{ number_format($item->price_at_sale) }}</span>
            <span>Rp {{ number_format($item->subtotal) }}</span>
        </div>
    @endif

    {{-- GAME DIGITAL --}}
    @if($item->game)
        <div class="b">{{ $item->game->name }}</div>
        <div class="f">
            <span>1 x {{ number_format($item->price_at_sale) }}</span>
            <span>Rp {{ number_format($item->subtotal) }}</span>
        </div>

        <div class="box">
            <div class="b" style="color:green;font-size:14px">MAIN LANGSUNG!</div>
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=140x140&data={{ urlencode(route('game.play', $item->game->id)) }}" class="qr">
            <div style="font-size:10px;word-break:break-all;margin:5px 0">
                {{ route('game.play', $item->game->id) }}
            </div>
            <div style="color:green;font-size:10px">Scan QR → langsung main!</div>
        </div>
    @endif
@endforeach

<div class="d"></div>

<div class="f b"><span>TOTAL</span><span>Rp {{ number_format($transaction->total_amount) }}</span></div>
<div class="f"><span>Dibayar</span><span>Rp {{ number_format($transaction->paid_amount) }}</span></div>
<div class="f b"><span>Kembalian</span><span>Rp {{ number_format($transaction->change_amount) }}</span></div>

<div class="d"></div>

<div class="c" style="font-size:11px">
    ~~~ TERIMA KASIH ~~~<br>
    <b>Warung Nasgor Ale</b><br>
    Makan + Main Game = Happy!
</div>

<script>window.print()</script>
</body>
</html>