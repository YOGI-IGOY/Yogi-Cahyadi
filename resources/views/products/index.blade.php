@extends('layouts.app')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1>Daftar Menu Kopi</h1>
        <a href="/products/create" class="btn btn-success">+ Tambah Baru</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th width="40%">Deskripsi</th>
                <th>Harga</th>
                <th width="20%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td><strong>{{ $product->name }}</strong></td>
                    <td style="color: #666;">{{ $product->description }}</td>
                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>
                        <a href="/products/{{ $product->id }}/edit" class="btn btn-warning">Edit</a>
                        
                        <form action="/products/{{ $product->id }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin hapus?')" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection