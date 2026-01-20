@extends('layouts.admin')

@section('title', 'Profil Admin')

@section('content')
<div class="min-vh-100" style="background:#0f1b2d">
<div class="container-fluid px-4 px-lg-5 py-4 text-white">

    {{-- Header --}}
    <div class="mb-4">
    <h2 class="fw-bold">👤 Informasi Akun Admin</h2>
    <p class="text-secondary">Manajemen profil administrator sistem Amora.</p>
    <hr class="border-secondary" />
    </div>

    {{-- Stats --}}
    <div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="p-4 rounded-4 shadow-sm" style="background:#13243b">
        <div class="d-flex justify-content-between mb-2">
            <span>Chat Dikelola</span><span class="text-success">+12%</span>
        </div>
        <h3 class="fw-bold">1,284</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-4 rounded-4 shadow-sm" style="background:#13243b">
        <div class="d-flex justify-content-between mb-2">
            <span>Analisis Sentimen</span><span class="text-success">+5%</span>
        </div>
        <h3 class="fw-bold">856</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-4 rounded-4 shadow-sm" style="background:#13243b">
        <div class="d-flex justify-content-between mb-2">
            <span>Database Lagu</span><span class="text-success">+200 hari ini</span>
        </div>
        <h3 class="fw-bold">45,000+</h3>
        </div>
    </div>
    </div>

    {{-- Profile Card --}}
    <div class="mx-auto" style="max-width:900px">
    <div class="rounded-4 shadow-lg overflow-hidden" style="background:#13243b">

        {{-- Banner --}}
        <div style="height:120px;background:linear-gradient(90deg,#43a047,#81c784)"></div>

        <div class="px-4 px-md-5 pb-5">

        {{-- Avatar --}}
        <div class="position-relative" style="margin-top:-60px;width:120px">
            <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?q=80&w=200" class="rounded-circle border border-4 border-dark shadow" width="120" height="120">
        </div>

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mt-3 mb-4">
            <div>
            <h3 class="fw-bold">Admin Amora</h3>
            <span class="text-success">🛡 Senior AI Administrator</span>
            </div>
            <button class="btn btn-outline-success fw-bold">Edit Profil</button>
        </div>

        {{-- Information Grid --}}
        <div class="row g-4">
            <div class="col-md-6">
            <p class="text-secondary mb-1">Nama Lengkap</p>
            <p class="fw-semibold">Admin Amora</p>

            <p class="text-secondary mb-1 mt-3">Email</p>
            <p class="fw-semibold">admin@amora-music.ai</p>

            <p class="text-secondary mb-1 mt-3">Tanggal Bergabung</p>
            <p class="fw-semibold">Januari 2024</p>
            </div>
            <div class="col-md-6">
            <p class="text-secondary mb-1">Bio</p>
            <blockquote class="border-start border-success ps-3 fst-italic text-secondary">
                Pencinta musik dan pengembang sistem AI. Bertanggung jawab atas pengelolaan dataset lagu dan optimasi bot Amora.
            </blockquote>

            <div class="alert alert-warning mt-4">
                <strong>Keamanan Akun</strong><br>
                Password terakhir diperbarui 30 hari lalu.<br>
                <a href="#" class="fw-bold">Ubah Password</a>
            </div>
        </div>
</div>

        {{-- Danger Zone --}}
        <hr class="border-secondary mt-5">
        <h6 class="text-danger fw-bold">Zona Berbahaya</h6>
        <button class="btn btn-sm btn-outline-danger">Hapus akun admin permanen</button>

        </div>
    </div>
</div>

</div>
</div>
@endsection
