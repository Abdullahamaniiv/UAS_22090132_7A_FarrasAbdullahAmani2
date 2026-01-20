@extends('layouts.user')

@section('title', 'Playlist Lagu Saya')

@section('content')

<div class="container d-flex align-items-center justify-content-center" style="min-height:85vh">
    <div class="w-100" style="max-width: 720px">

```
    <!-- Title -->
    <div class="text-center mb-4">
        <h2 class="fw-semibold">🎶 Playlist Lagu</h2>
        <p class="text-secondary">(Template Kosong)</p>
        <hr class="mx-auto mt-3" style="width:260px; border-top:2px solid #38bdf8; opacity:.8">
    </div>

    <!-- Card -->
    <div class="auth-card p-4">

        <!-- Create Playlist -->
        <form action="#" method="POST" class="mb-4">
            @csrf
            <label class="form-label text-secondary">Buat Playlist Baru</label>
            <div class="input-group">
                <input type="text" name="playlist_name" class="form-control"
                    placeholder="Nama Playlist Baru...">
                <button class="btn btn-outline-info" type="submit">Buat</button>
            </div>
        </form>

        <!-- Playlist Info -->
        <div class="mb-3 small text-secondary">
            Playlist Anda (0) | User ID Simulasi: <span class="text-info">MOCK_USER_12345</span>
        </div>

        <!-- Empty State -->
        <div class="text-center text-secondary py-4">
            <div style="font-size:2rem">📂</div>
            <p class="mt-2">Anda belum memiliki playlist.<br>Silakan buat yang baru!</p>
        </div>

    </div>
</div>
```

</div>
@endsection
