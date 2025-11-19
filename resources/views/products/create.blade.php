@extends('layouts.app')

@section('content')
    <h1>Tambah Produk Baru</h1>
    
    <form action="/products" method="POST">
        @csrf
        <label>Nama Produk</label>
        <input type="text" name="name" required placeholder="Contoh: Espresso">

        <label>Deskripsi</label>
        <textarea name="description" rows="4"></textarea>

        <label>Harga (Rp)</label>
        <input type="number" name="price" required placeholder="15000">

        <button type="submit" class="btn btn-success" style="width: 100%;">Simpan</button>
    </form>
    <br>
    <a href="/products" style="text-decoration: none; color: #666;">← Kembali</a>
@endsection