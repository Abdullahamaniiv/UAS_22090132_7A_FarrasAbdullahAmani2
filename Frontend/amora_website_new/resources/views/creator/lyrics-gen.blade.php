@extends('layouts.app')

@section('title', 'Generator Lirik AI ')

@section('content')

<div class="container d-flex align-items-center justify-content-center" style="min-height:85vh">
    <div class="w-100" style="max-width: 680px">

```
    <!-- Title -->
    <div class="text-center mb-4">
        <h2 class="fw-semibold">📝 Generator Lirik AI</h2>
        <hr class="mx-auto mt-3" style="width:220px; border-top:2px solid #38bdf8; opacity:.8">
    </div>

    <!-- Card -->
    <div class="auth-card p-4">
        <form action="#" method="POST">
            @csrf

            <!-- Topic -->
            <div class="mb-4">
                <label class="form-label text-secondary">Topik atau Deskripsi Lirik</label>
                <input type="text" name="topic" class="form-control"
                    placeholder="Contoh: Perasaan rindu di senja hari">
            </div>

            <!-- Style & Structure -->
            <div class="row g-4 mb-4">

                <!-- Style -->
                <div class="col-md-6">
                    <label class="form-label text-secondary">Gaya atau Genre Musik</label>
                    <input type="text" name="style" class="form-control"
                        placeholder="Contoh: Pop Akustik, Rap, Melankolis">
                </div>

                <!-- Structure -->
                <div class="col-md-6">
                    <label class="form-label text-secondary">Struktur Lagu</label>
                    <select name="structure" class="form-select">
                        <option value="full">Lagu Penuh (Verse + Chorus)</option>
                        <option value="verse_chorus">Verse + Chorus</option>
                        <option value="short">Lirik Pendek</option>
                    </select>
                </div>
            </div>

            <!-- Submit -->
            <div class="text-center">
                <button type="submit" class="btn btn-amora px-5 py-2 rounded-pill">
                    ✒️ Generate Lirik (50 Kredit)
                </button>
            </div>

            <!-- Result -->
            <div class="mt-4">
                <label class="form-label text-secondary">Hasil Lirik (Mock):</label>
                <div class="bg-dark rounded-3 p-3 text-light" style="white-space:pre-line">
                    Senja meredup di ujung matamu\nLangit pun diam mendengar rindu\nLangkahku terhenti di antara waktu\nMenunggu namamu kembali memanggilku\n\n(Reff)\nJika jarak ini harus ada\nBiarlah doa jadi jembatan kita
                </div>
            </div>
        </form>
    </div>
</div>
```

</div>
@endsection
