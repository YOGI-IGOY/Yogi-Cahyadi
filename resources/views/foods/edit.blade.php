@extends('layouts.app')

@section('content')
    <h1>Edit Makanan</h1>
    <form action="/foods/{{ $food->id }}" method="POST">
        @csrf @method('PUT')
        
        <label>Nama Makanan</label>
        <input type="text" name="name" value="{{ $food->name }}" required>

        <label>Deskripsi</label>
        <textarea name="description" rows="4">{{ $food->description }}</textarea>

        <label>Harga (Rp)</label>
        <input type="number" name="price" value="{{ $food->price }}" required>

        <button type="submit" class="btn btn-primary" style="width: 100%;">Update</button>
    </form>
    <br>
    <a href="/foods" style="text-decoration: none; color: #666;">← Kembali</a>
@endsection