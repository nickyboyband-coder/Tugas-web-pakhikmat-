<!DOCTYPE html>
<html>
<head>
    <title>Payments</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="detail-page">

    <div class="detail-card">
        <h2 style="margin-top:0;">Riwayat Pembayaran</h2>

        @if(session('success'))
            <p style="color:green;">{{ session('success') }}</p>
        @endif

        @if($payments->isEmpty())
            <p>Belum ada pembayaran.</p>
            <a href="/home" class="btn">Belanja</a>
        @else
            <table border="1" width="100%" cellpadding="10" cellspacing="0" style="background:white;">
                <thead>
                    <tr>
                        <th align="left">ID</th>
                        <th align="left">Tanggal</th>
                        <th align="left">Metode</th>
                        <th align="left">Amount</th>
                        <th align="left">Status</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($payments as $p)
                    <tr>
                        <td>{{ $p->id }}</td>
                        <td>{{ $p->created_at }}</td>
                        <td>{{ $p->payment_method }}</td>
                        <td>{{ $p->amount }}</td>
                        <td>{{ $p->status }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif

        <a href="/home" class="btn" style="margin-top:14px; display:inline-block;">Back</a>

    </div>
</div>

</body>
</html>

