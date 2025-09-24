@extends('layouts.app')

@section('title', 'Data Keuangan Desa')

@section('content')
<div class="container">
    <h2 class="mb-4">Data Keuangan Desa</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('keuangan.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Tambah Data Keuangan
    </a>

    <div class="mb-3">
        <h5>Saldo Saat Ini: <strong>Rp {{ number_format($saldo, 0, ',', '.') }}</strong></h5>
    </div>

    @if($data->count())
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Keterangan</th>
                    <th>Nominal (Rp)</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $index => $item)
                <tr>
                    <td>{{ $data->firstItem() + $index }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                    <td>{{ ucfirst($item->jenis) }}</td>
                    <td>{{ $item->keterangan }}</td>
                    <td>{{ number_format($item->nominal, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('keuangan.edit', $item->id) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        {{-- tombol hapus sudah ada --}}
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>

        {{ $data->links() }}
    @else
        <p>Belum ada data keuangan.</p>
    @endif
</div>
@endsection
