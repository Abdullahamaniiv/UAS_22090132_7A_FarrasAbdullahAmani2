@extends('layouts.user')

@section('title', 'Koleksi Musik Saya')

@section('content')
<div class="container-fluid py-4" style="background: linear-gradient(180deg, #0f172a 0%, #111827 100%); min-height: 100vh;">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h4 class="text-white fw-bold mb-0">🎵 Koleksi Musik Saya</h4>
        <div class="btn-group">
            <button class="btn btn-sm btn-warning" title="Tambah Musik">
                <i class="bi bi-plus-lg"></i>
            </button>
            <button class="btn btn-sm btn-primary" title="Mode List">
                <i class="bi bi-list"></i>
            </button>
            <button class="btn btn-sm btn-secondary" title="Mode Grid">
                <i class="bi bi-grid"></i>
            </button>
        </div>
    </div>

    <p class="text-secondary small">0 Lagu dalam Koleksi</p>

    <div class="card border-0 shadow-sm" style="background-color: #1f2937;">
        <div class="table-responsive">
            <table class="table table-dark table-hover mb-0 align-middle">
                <thead style="background-color: #111827;">
                    <tr class="text-uppercase text-secondary small">
                        <th>Judul</th>
                        <th>Artis</th>
                        <th>Genre</th>
                        <th>Durasi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="5" class="text-center text-secondary py-5">
                            Koleksi Anda kosong. Mulai buat musik sekarang!
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="alert alert-dark mt-4 border-0" style="background-color: #1e293b;">
        <small class="text-secondary">
            <strong>ID Pengguna Saat Ini:</strong> <span class="text-warning">N/A (Memuat atau Mock)</span><br>
            Catatan: Data di atas disimulasikan menggunakan Firestore. Aksi (Play, Unduh, Hapus) saat ini dicatat ke konsol.
        </small>
    </div>
</div>
@endsection
