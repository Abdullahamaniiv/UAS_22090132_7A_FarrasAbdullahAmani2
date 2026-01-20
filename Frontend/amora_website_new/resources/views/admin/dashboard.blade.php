@extends('layouts.admin')

@section('content')

<h2 class="fw-bold mb-1">
    <i class="bi bi-bar-chart-line me-2"></i>
    Dashboard Administrator
</h2>
<p class="text-secondary mb-4">
    Ikhtisar dan metrik utama sistem Amora Studio.
</p>

<hr class="border-secondary">

{{-- STAT CARDS --}}
<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card bg-dark text-white p-3 h-100">
            <small>Total Pengguna</small>
            <h3 class="fw-bold">45.8K</h3>
            <span class="text-success small">▲ +12% (30 Hari)</span>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-dark text-white p-3 h-100">
            <small>Langganan Pro Aktif</small>
            <h3 class="fw-bold">1.2K</h3>
            <span class="text-success small">▲ +4.5%</span>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-dark text-white p-3 h-100">
            <small>Kredit AI Terpakai</small>
            <h3 class="fw-bold">8.1M</h3>
            <span class="text-success small">▲ +28%</span>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-dark text-white p-3 h-100">
            <small>Pendapatan (Bulan Ini)</small>
            <h3 class="fw-bold">$55K</h3>
            <span class="text-success small">▲ +9.1%</span>
        </div>
    </div>

</div>

{{-- GRAFIK & AKTIVITAS --}}
<div class="row g-4 mb-4">

    <div class="col-md-8">
        <div class="card bg-dark text-white p-4 h-100">
            <h6 class="mb-3">
                <i class="bi bi-graph-up me-2"></i>
                Trend Generasi Gambar (6 Bulan)
            </h6>

            <div class="border border-secondary rounded p-5 text-center text-secondary">
                [ Placeholder Grafik ]
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-dark text-white p-4 h-100">
            <h6 class="mb-3">
                <i class="bi bi-clock-history me-2"></i>
                Aktivitas Terbaru
            </h6>

            <ul class="list-unstyled small">
                <li class="mb-2">👤 Pengguna baru: JaneDoe</li>
                <li class="mb-2">🎨 Album selesai (Fantasi)</li>
                <li class="mb-2">💳 Langganan diperbarui</li>
                <li class="mb-2">⚙️ API usage meningkat</li>
            </ul>
        </div>
    </div>

</div>

{{-- KESEHATAN SISTEM --}}
<div class="card bg-dark text-white p-4">
    <h6 class="mb-3">
        <i class="bi bi-heart-pulse me-2"></i>
        Kesehatan Sistem
    </h6>

    <div class="d-flex justify-content-between mb-2">
        <span>Layanan AI</span>
        <span class="badge bg-success">Beroperasi Penuh</span>
    </div>

    <div class="d-flex justify-content-between mb-2">
        <span>Database Pengguna</span>
        <span class="badge bg-success">Beroperasi Penuh</span>
    </div>

    <div class="d-flex justify-content-between">
        <span>Antrian Background</span>
        <span class="badge bg-warning text-dark">Tertunda (0)</span>
    </div>
</div>

@endsection
