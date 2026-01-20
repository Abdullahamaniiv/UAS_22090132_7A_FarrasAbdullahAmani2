@extends('layouts.app')

@section('title', 'Lyrics Editor')

@section('content')

<div class="container d-flex align-items-center justify-content-center" style="min-height:85vh">
    <div class="w-100" style="max-width: 820px">

```
    <!-- Title -->
    <div class="text-center mb-4">
        <h2 class="fw-semibold">🎼 Lyrics Editor</h2>
        <p class="text-secondary mb-1">Tulis, sunting, dan sempurnakan lirikmu</p>
        <hr class="mx-auto mt-3" style="width:260px; border-top:2px solid #38bdf8; opacity:.8">
    </div>

    <!-- Card -->
    <div class="auth-card p-4">
        <form action="#" method="POST">
            @csrf

            <!-- Song Title -->
            <div class="mb-3">
                <label class="form-label text-secondary">Judul Lagu</label>
                <input type="text" name="title" class="form-control" placeholder="Contoh: Senja yang Menunggu">
            </div>

            <!-- Lyrics Editor -->
            <div class="mb-4">
                <label class="form-label text-secondary">Lirik Lagu</label>
                <textarea name="lyrics" rows="12" class="form-control" style="font-family:monospace"
                    placeholder="[Verse 1]\nTulis bait pertamamu di sini...\n\n[Chorus]\nBiarkan reff mengalir bebas..."></textarea>
            </div>

            <!-- Tools -->
            <div class="row g-3 mb-4">

                <div class="col-md-4">
                    <label class="form-label text-secondary">Struktur</label>
                    <select class="form-select" name="structure">
                        <option>Verse + Chorus</option>
                        <option>Verse + Pre-Chorus + Chorus</option>
                        <option>Verse + Chorus + Bridge</option>
                        <option>Lirik Bebas</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label text-secondary">Mood</label>
                    <select class="form-select" name="mood">
                        <option>Melankolis</option>
                        <option>Ceria</option>
                        <option>Tenang</option>
                        <option>Gelisah</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label text-secondary">Bahasa</label>
                    <select class="form-select" name="language">
                        <option>Indonesia</option>
                        <option>English</option>
                        <option>Campuran</option>
                    </select>
                </div>

            </div>

            <!-- Actions -->
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <button type="submit" class="btn btn-amora px-4 rounded-pill">💾 Simpan Lirik</button>
                <button type="button" class="btn btn-outline-light px-4 rounded-pill">✨ Perbaiki dengan AI</button>
                <button type="button" class="btn btn-outline-info px-4 rounded-pill">🎵 Kirim ke Generator Musik</button>
            </div>

            <!-- Notes -->
            <div class="text-center mt-4 small text-secondary">
                Setiap kata adalah nada yang belum terdengar.
            </div>

        </form>
    </div>
</div>
```

</div>
@endsection
