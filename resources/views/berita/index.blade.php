@extends('layouts.app')

@section('title', 'Berita & Pengumuman')

@section('content')
<div class="container">
    <h2 class="mb-4">Berita & Pengumuman</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('berita.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Tambah Berita Baru
    </a>

    @if($beritas->count())
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($beritas as $index => $berita)
                <tr>
                    <td>{{ $beritas->firstItem() + $index }}</td>
                    <td><a href="{{ route('berita.show', $berita->slug) }}">{{ $berita->judul }}</a></td>
                    <td>{{ \Carbon\Carbon::parse($berita->tanggal)->format('d-m-Y') }}</td>
                    <td>
                        <a href="{{ route('berita.edit', $berita->id) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('berita.destroy', $berita->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin hapus berita ini?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" type="submit">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $beritas->links() }}
    @else
        <p>Belum ada berita.</p>
    @endif
</div>
@endsection
