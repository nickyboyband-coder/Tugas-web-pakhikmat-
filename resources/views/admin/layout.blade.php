<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f4f6f9;
        }

        .sidebar {
            width: 220px;
            height: 100vh;
            background: #111827;
            color: white;
            position: fixed;
            padding: 20px;
        }

        .sidebar h2 {
            color: #00d1ff;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 10px;
            margin-bottom: 5px;
            border-radius: 8px;
        }

        .sidebar a:hover {
            background: #1f2937;
            color: white;
        }

        .main {
            margin-left: 240px;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .topbar {
            background: white;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
        }

        .btn-logout {
            background: red;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>ADMIN</h2>

    <a href="/admin/dashboard">🏠 Dashboard</a>
    <a href="/admin/users">👤 Users</a>
    <a href="/profile">⚙️ Profile</a>
</div>

<div class="main">

    <div class="topbar">
        <div>Welcome, {{ Auth::user()->name }}</div>

        <form action="{{ route('logout') }}" method="POST" style="margin:0;">
            @csrf
            <button class="btn-logout" type="submit">Logout</button>
        </form>
    </div>

    @yield('content')

</div>

</body>
</html>

