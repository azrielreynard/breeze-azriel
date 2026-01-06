@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Daftar Produk</h2>

    @if(Auth::user()->role === 'admin')
        <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">
            Tambah Produk
        </a>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>Nama</th>
            <th>SKU</th>
            <th>Stok</th>
            <th>Harga</th>
        </tr>
        @foreach($products as $product)
        <tr>
            <td>{{ $product->name }}</td>
            <td>{{ $product->sku }}</td>
            <td>{{ $product->stock }}</td>
            <td>{{ $product->price }}</td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
