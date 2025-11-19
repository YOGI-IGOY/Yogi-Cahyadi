@extends('layouts.app')

@section('content')
    <h1>Tambah Makanan Baru</h1>
    <form action="/foods" method="POST">
        @csrf
        <label>Nama Makanan</label>
        <input type="text" name="name" required placeholder="Contoh: Nasi Goreng Spesial">

        <label>Deskripsi</label>
        <textarea name="description" rows="4"></textarea>

        <label>Harga (Rp)</label>
        <input type="number" name="price" required placeholder="25000">

        <button type="submit" class="btn btn-success" style="width: 100%;">Simpan</button>
    </form>
    <br>
    <a href="/foods" style="text-decoration: none; color: #666;">← Kembali</a>
@endsection