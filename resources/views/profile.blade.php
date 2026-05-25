<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="profile-page">
    <div class="profile-box">
        <div class="profile-content">
            <img src="{{ asset('assets/images/rajo.png') }}" class="logo">

            <h1 class="title">PROFILE</h1>

            <label style="display:block; font-weight:600; margin:10px 0 6px;">Nama</label>
            <input type="text" value="{{ Auth::user()->name }}" class="input" readonly>

            <label style="display:block; font-weight:600; margin:10px 0 6px;">Email</label>
            <input type="email" value="{{ Auth::user()->email }}" class="input" readonly>

            <a href="/home" class="btn">Back</a>
        </div>
    </div>
</div>

</body>
</html>
