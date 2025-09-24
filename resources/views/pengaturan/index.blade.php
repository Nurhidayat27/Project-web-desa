@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
<div class="container">
    <h2 class="mb-4">Pengaturan Profil Desa</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('pengaturan.profil.update') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nama_desa" class="form-label">Nama Desa</label>
            <input type="text" name="nama_desa" id="nama_desa" class="form-control @error('nama_desa') is-invalid @enderror" value="{{ old('nama_desa', $profil->nama_desa ?? '') }}" required>
            @error('nama_desa')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea name="alamat" id="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror" required>{{ old('alamat', $profil->alamat ?? '') }}</textarea>
            @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="telepon" class="form-label">Telepon</label>
            <input type="text" name="telepon" id="telepon" class="form-control @error('telepon') is-invalid @enderror" value="{{ old('telepon', $profil->telepon ?? '') }}">
            @error('telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $profil->email ?? '') }}">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="visi" class="form-label">Visi</label>
            <textarea name="visi" id="visi" rows="3" class="form-control @error('visi') is-invalid @enderror">{{ old('visi', $profil->visi ?? '') }}</textarea>
            @error('visi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="misi" class="form-label">Misi</label>
            <textarea name="misi" id="misi" rows="3" class="form-control @error('misi') is-invalid @enderror">{{ old('misi', $profil->misi ?? '') }}</textarea>
            @error('misi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-primary">Simpan Profil</button>
    </form>
</div>
@endsection
