@extends('layouts.app')

@section('title', 'Program Desa')

@section('content')
<div class="container">
    <h2 class="mb-4">Daftar Program Desa</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('program_desa.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Tambah Program Desa
    </a>

    @if($programs->count())
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Program</th>
                    <th>Status</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($programs as $index => $program)
                <tr>
                    <td>{{ $programs->firstItem() + $index }}</td>
                    <td>{{ $program->nama_program }}</td>
                    <td>{{ ucfirst($program->status) }}</td>
                    <td>{{ \Carbon\Carbon::parse($program->tanggal_mulai)->format('d-m-Y') }}</td>
                    <td>{{ $program->tanggal_selesai ? \Carbon\Carbon::parse($program->tanggal_selesai)->format('d-m-Y') : '-' }}</td>
                    <td>
                        <a href="{{ route('program_desa.edit', $program->id) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('program_desa.destroy', $program->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin hapus program ini?');">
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

        {{ $programs->links() }}
    @else
        <p>Belum ada program desa.</p>
    @endif
</div>
@endsection
