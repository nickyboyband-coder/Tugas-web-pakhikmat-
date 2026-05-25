<!DOCTYPE html>
<html>
<head>
    <title>Cart</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="detail-page">

    <div class="detail-card">

        <h2 style="margin-top:0;">Your Cart</h2>

        @if(session('success'))
            <p style="color:green;">{{ session('success') }}</p>
        @endif
        @if(session('error'))
            <p style="color:red;">{{ session('error') }}</p>
        @endif

        @if($items->isEmpty())
            <p>Cart masih kosong.</p>
            <a href="/home" class="btn">Back</a>
        @else
            <table border="1" width="100%" cellpadding="10" cellspacing="0" style="background:white;">
                <thead>
                    <tr>
                        <th align="left">Produk</th>
                        <th align="left">Harga</th>
                        <th align="left">Qty</th>
                        <th align="left">Subtotal</th>
                        <th align="left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $it)
                        <tr>
                            <td>
                                @if($it->product && $it->product->image)
                                    <img src="{{ asset('assets/images/'.$it->product->image) }}" style="width:60px; height:auto; display:block;">
                                @endif
                                <b>{{ $it->product->name }}</b>
                            </td>
                            <td>{{ $it->price }}</td>
                            <td>
                                <form action="{{ url('/cart/items/'.$it->id) }}" method="POST" style="display:flex; gap:8px; align-items:center;">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="quantity" value="{{ $it->quantity }}" min="1" max="99" style="width:80px; padding:6px;">
                                    <button type="submit" class="btn" style="padding:6px 10px;">Update</button>
                                </form>
                            </td>
                            <td>{{ $it->quantity * $it->price }}</td>
                            <td>
                                <form action="{{ url('/cart/items/'.$it->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn" style="background:#ef4444; border:none; color:white; padding:6px 10px; cursor:pointer;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="margin-top:16px; background:white; padding:16px; border-radius:12px;">
                <p style="margin:0 0 8px;">Subtotal: <b>{{ $cart->subtotal }}</b></p>
                <p style="margin:0 0 12px;">Total: <b>{{ $cart->total }}</b></p>

                <a href="/cart/checkout" class="btn">Lanjut ke Pembayaran</a>
                <a href="/home" class="btn" style="margin-left:8px;">Tambah Lagi</a>

            </div>
        @endif

    </div>
</div>

</body>
</html>

