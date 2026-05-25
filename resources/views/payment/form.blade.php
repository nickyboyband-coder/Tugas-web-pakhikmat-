<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="detail-page">

    <div class="detail-card">
        <h2 style="margin-top:0;">Checkout & Pembayaran</h2>

        @if(session('success'))
            <p style="color:green;">{{ session('success') }}</p>
        @endif

        <p style="margin-bottom:12px;">Total yang harus dibayar: <b>{{ $cart->total }}</b></p>

        <form action="/payments" method="POST">
            @csrf

            <label style="display:block; font-weight:600; margin:10px 0 6px;">Metode Pembayaran</label>
            <select name="payment_method" required style="width:100%; padding:10px; border:1px solid #e5e7eb; border-radius:10px;">
                <option value="bank_transfer">Bank Transfer</option>
                <option value="qris">QRIS</option>
                <option value="cash_on_delivery">COD</option>
            </select>

            <button type="submit" class="btn" style="margin-top:14px;">Bayar (Simulasi)</button>
        </form>

        <a href="/cart" class="btn" style="margin-top:10px; display:inline-block;">Kembali ke Cart</a>
        <a href="/payments" class="btn" style="margin-top:10px; display:inline-block; margin-left:8px; background:#111827; color:#fff; border:none;">Lihat Riwayat</a>


    </div>
</div>

</body>
</html>

