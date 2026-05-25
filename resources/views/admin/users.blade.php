@extends('admin.layout')

@section('title', 'Users')

@section('content')
<div class="card">
    <h2 style="margin-top:0;">Data Users</h2>

    <p style="color:#6b7280;">(Demo) List user belum terhubung dari database.</p>

    <table border="1" width="100%" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th style="text-align:left;">ID</th>
                <th style="text-align:left;">Nama</th>
                <th style="text-align:left;">Email</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>{{ Auth::user()->name }}</td>
                <td>{{ Auth::user()->email }}</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection

