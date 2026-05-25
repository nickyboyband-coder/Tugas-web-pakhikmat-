@extends('admin.layout')

@section('title', 'Profile')

@section('content')
<div class="card">
    <h1 style="margin-top:0;">Profile</h1>

    <p><b>Nama:</b> {{ Auth::user()->name }}</p>
    <p><b>Email:</b> {{ Auth::user()->email }}</p>
    <p><b>Role:</b> {{ Auth::user()->role }}</p>
</div>
@endsection

