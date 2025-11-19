@extends('layouts.app')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1>Daftar Makanan</h1>
        <a href="/foods/create" class="btn btn-success">+ Tambah Makanan</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nama Makanan</th>
                <th width="40%">Deskripsi</th>
                <th>Harga</th>
                <th width="20%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($foods as $food)
                <tr>
                    <td><strong>{{ $food->name }}</strong></td>
                    <td style="color: #666;">{{ $food->description }}</td>
                    <td>Rp {{ number_format($food->price, 0, ',', '.') }}</td>
                    <td>
                        <a href="/foods/{{ $food->id }}/edit" class="btn btn-warning">Edit</a>
                        <form action="/foods/{{ $food->id }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin hapus?')" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection