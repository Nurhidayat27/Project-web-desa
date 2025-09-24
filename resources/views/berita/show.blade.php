@extends('layouts.app')

@section('title', $berita->judul)

@section('content')
<div class="container">
    <h1 class="mb-3">{{ $berita->judul }}</h1>
    <small class="text-muted">Dipublikasikan pada {{ \Carbon\Carbon::parse($berita->tanggal)->format('d-m-Y') }}</small>

    @if($berita->gambar)
        <div class="my-4">
            <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" style="max-width: 100%; border-radius: 8px;">
        </div>
    @endif

    <div class="berita-content" style="white-space: pre-line;">
        {!! nl2br(e($berita->isi)) !!}
    </div>

    <a href="{{ route('berita.index') }}" class="btn btn-secondary mt-4">Kembali ke Daftar Berita</a>
</div>
@endsection
