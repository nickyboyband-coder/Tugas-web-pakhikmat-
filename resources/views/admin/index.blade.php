@extends('admin.layout')

@section('title', 'Products')

@section('content')
<div class="card">
    <div style="display:flex; align-items:center; justify-content:space-between; gap:16px;">
        <h1 style="margin:0;">Products</h1>
        <a href="/admin/products/create" class="btn" style="text-decoration:none; padding:8px 12px; border:1px solid #e5e7eb; border-radius:10px; display:inline-block;">
            Tambah Produk
        </a>
    </div>

    <hr style="border:none; border-top:1px solid #eee; margin:16px 0;">

    @if($products->isEmpty())
        <p>Belum ada produk.</p>
    @else
        <table border="1" width="100%" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th style="text-align:left;">ID</th>
                    <th style="text-align:left;">Nama</th>
                    <th style="text-align:left;">Harga</th>
                    <th style="text-align:left;">Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $p)
                    <tr>
                        <td>{{ $p->id }}</td>
                        <td>{{ $p->name }}</td>
                        <td>{{ $p->price }}</td>
                        <td>{{ $p->description }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection

