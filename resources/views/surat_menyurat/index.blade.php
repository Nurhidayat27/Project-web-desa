@extends('layouts.app')  {{-- sesuaikan dengan layout kamu --}}

@section('title', 'Daftar Surat Menyurat')

@section('content')
<div class="container">
    <h2 class="mb-4">Daftar Surat Menyurat</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('surat_menyurat.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Tambah Surat Baru
    </a>

    @if($surats->count())
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nomor Surat</th>
                    <th>Tanggal Surat</th>
                    <th>Pengirim</th>
                    <th>Perihal</th>
                    <th>File Surat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($surats as $index => $surat)
                <tr>
                    <td>{{ $surats->firstItem() + $index }}</td>
                    <td>{{ $surat->nomor_surat }}</td>
                    <td>{{ \Carbon\Carbon::parse($surat->tanggal_surat)->format('d-m-Y') }}</td>
                    <td>{{ $surat->pengirim }}</td>
                    <td>{{ $surat->perihal }}</td>
                    <td>
                        @if($surat->file_surat_path)
                            <a href="{{ asset('storage/' . $surat->file_surat_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-file"></i> Lihat File
                            </a>
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        {{-- Contoh tombol aksi (edit/hapus) bisa ditambahkan di sini --}}
                        <form action="{{ route('surat_menyurat.destroy', $surat->id) }}" method="POST" onsubmit="return confirm('Yakin ingin hapus surat ini?');" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" type="submit"><i class="fas fa-trash"></i> Hapus</button>
                        </form>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $surats->links() }} {{-- pagination --}}
    @else
        <p>Belum ada data surat menyurat.</p>
    @endif
</div>
@endsection
