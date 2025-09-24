@extends('layouts.app')

@section('title', 'Dashboard Desa')

@section('content')
    <h4 class="mb-3">Dashboard Utama</h4>
    <p class="text-muted">Ringkasan informasi desa dan statistik terkini</p>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card p-3 stats-card">
                <div class="p-2 bg-blue-100 rounded-lg">
                <span class="text-2xl">👥</span>
                </div>
                <div>
                    <h5>2,847</h5>
                    <small>Total Penduduk</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 stats-card">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <span class="text-2xl">🏠</span>
                </div>
                <div>
                    <h5>892</h5>
                    <small>Kepala Keluarga</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 stats-card">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <span class="text-2xl">📄</span>
                </div>
                <div>
                    <h5>156</h5>
                    <small>Surat Bulan Ini</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 stats-card">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <span class="text-2xl">💰</span>
                </div>                
                <div>
                    <h5>2.5M</h5>
                    <small>Dana Desa</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity & Program -->
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card p-3">
                <h6>Aktivitas Terbaru</h6>
                <hr>
                <p>📄 Surat Keterangan Domisili - <small>Budi Santoso (2 jam lalu)</small></p>
                <p>👤 Pendaftaran Penduduk Baru - <small>Siti Aminah (4 jam lalu)</small></p>
                <p>📢 Pengumuman Gotong Royong - <small>Admin (1 hari lalu)</small></p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3">
                <h6>Program Desa Aktif</h6>
                <hr>
                <p>Bantuan Sosial <small class="text-muted">245 penerima manfaat</small></p>
                <div class="progress mb-2">
                    <div class="progress-bar bg-success" style="width: 90%"></div>
                </div>
                <p>Pembangunan Jalan <small class="text-muted">Progress 60%</small></p>
                <div class="progress mb-2">
                    <div class="progress-bar bg-primary" style="width: 60%"></div>
                </div>
                <p>Pelatihan UMKM <small class="text-muted">32 peserta terdaftar</small></p>
                <div class="progress">
                    <div class="progress-bar bg-warning" style="width: 40%"></div>
                </div>
            </div>
        </div>
    </div>
@endsection
