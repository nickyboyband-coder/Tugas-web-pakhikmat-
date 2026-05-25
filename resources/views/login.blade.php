<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container" style="max-width:420px; margin:40px auto; padding:20px; background:#fff; border-radius:14px; box-shadow:0 10px 25px rgba(0,0,0,.08);">
    <h1 style="margin-top:0;">LOGIN</h1>

    @if(session('error'))
        <p style="color:red; margin:8px 0;">{{ session('error') }}</p>
    @endif

    @if(session('success'))
        <p style="color:green; margin:8px 0;">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <ul style="color:#b91c1c;">
            @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf

        <input type="email" name="email" placeholder="Email" style="width:100%; padding:10px; border:1px solid #e5e7eb; border-radius:10px; margin:10px 0;" required>
        <input type="password" name="password" placeholder="Password" style="width:100%; padding:10px; border:1px solid #e5e7eb; border-radius:10px; margin:10px 0;" required>

        <button type="submit" style="width:100%; padding:10px; border:none; background:#111827; color:#fff; border-radius:10px; cursor:pointer;">Login</button>
    </form>

    <p style="margin-top:14px;">
        <a href="/register">Belum punya akun? Register</a>
    </p>
</div>

</body>
</html>
