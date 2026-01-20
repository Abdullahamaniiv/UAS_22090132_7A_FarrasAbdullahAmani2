@extends('layouts.user')

@section('title', 'Pengaturan Profil')

@section('content')

<div class="container d-flex justify-content-center py-5" style="min-height:100vh;">
    <div class="w-100" style="max-width: 820px;">

```
    <!-- Header -->
    <div class="mb-4 text-white">
        <h2 class="fw-bold d-flex align-items-center gap-2">
            👤 Pengaturan Profil
        </h2>
        <hr class="border-secondary">
    </div>

    <!-- Detail Akun -->
    <div class="mb-5 text-white">
        <h5 class="fw-semibold mb-3">👤 Detail Akun</h5>

        <div class="row mb-3 align-items-center">
            <div class="col-md-4 text-secondary">Username</div>
            <div class="col-md-8 fw-semibold">desainer_album_pro</div>
        </div>

        <div class="row mb-3 align-items-center">
            <div class="col-md-4 text-secondary">Alamat Email</div>
            <div class="col-md-6 fw-semibold">user.pro@amora.studio</div>
            <div class="col-md-2 text-end">
                <a href="#" class="link-light text-decoration-none">Ubah</a>
            </div>
        </div>

        <div class="row mb-3 align-items-center">
            <div class="col-md-4 text-secondary">Kata Sandi</div>
            <div class="col-md-6">ex: cec5z4=M8lD!qv@n</div>
            <div class="col-md-2 text-end">
                <a href="#" class="link-light text-decoration-none">Ubah Sandi</a>
            </div>
        </div>
    </div>

    <hr class="border-dark">

    <!-- Informasi Langganan -->
    <div class="mb-5 text-white">
        <h5 class="fw-semibold mb-3">💳 Informasi Langganan</h5>

        <div class="card bg-dark bg-opacity-50 border-0 rounded-4 p-4">
            <div class="row mb-2">
                <div class="col-md-6 text-secondary">Paket Aktif:</div>
                <div class="col-md-6 fw-bold text-warning">👑 Pro Kreator</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-6 text-secondary">Status:</div>
                <div class="col-md-6 text-success">✔ Aktif</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-6 text-secondary">Tanggal Perpanjangan:</div>
                <div class="col-md-6">15 November 2025</div>
            </div>
            <div class="row mb-4">
                <div class="col-md-6 text-secondary">Kredit AI Tersisa:</div>
                <div class="col-md-6 fw-semibold">Tak Terbatas</div>
            </div>

            <a href="#" class="link-light fw-semibold text-decoration-none">Kelola Langganan & Pembayaran</a>
        </div>
    </div>

    <hr class="border-dark mb-4">

    <!-- Logout -->
    <div class="d-grid">
        <form method="POST" action="/logout">
            @csrf
            <button class="btn btn-danger btn-lg rounded-3">
                🚪 Keluar dari Akun
            </button>
        </form>
    </div>

</div>
```

</div>
@endsection
