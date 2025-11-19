@extends('layouts.app')

@section('content')
    <h1>Edit Produk</h1>

    <form action="/products/{{ $product->id }}" method="POST">
        @csrf
        @method('PUT')
        
        <label>Nama Produk</label>
        <input type="text" name="name" value="{{ $product->name }}" required>

        <label>Deskripsi</label>
        <textarea name="description" rows="4">{{ $product->description }}</textarea>

        <label>Harga (Rp)</label>
        <input type="number" name="price" value="{{ $product->price }}" required>

        <button type="submit" class="btn btn-primary" style="width: 100%;">Update</button>
    </form>
    <br>
    <a href="/products" style="text-decoration: none; color: #666;">← Kembali</a>
@endsection