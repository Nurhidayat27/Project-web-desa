@extends('layouts.app')

@section('title', 'Data Penduduk')

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif


@section('content')
    <h1>Data Penduduk</h1>
    <a href="{{ route('penduduk.create') }}" class="btn btn-primary mb-3">Tambah Penduduk</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Umur</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penduduks as $index => $penduduk)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $penduduk->nama }}</td>
                    <td>{{ $penduduk->alamat }}</td>
                    <td>{{ $penduduk->umur }}</td>
                    <td>
                        <a href="{{ route('penduduk.edit', $penduduk->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('penduduk.destroy', $penduduk->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin ingin hapus?')" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
