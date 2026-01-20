@extends('layouts.app')

@section('titles', 'Pembuat Gambar Album AI')

@section('content')

<div class="container d-flex align-items-center justify-content-center" style="min-height:85vh">
    <div class="w-100" style="max-width: 700px">

```
    <!-- Title -->
    <div class="text-center mb-4">
        <h2 class="fw-semibold">🖼️ Pembuat Gambar Album AI</h2>
        <hr class="mx-auto mt-3" style="width:260px; border-top:2px solid #38bdf8; opacity:.8">
    </div>

    <!-- Card -->
    <div class="auth-card p-4">
        <form action="#" method="POST">
            @csrf

            <!-- Description -->
            <div class="mb-4">
                <label class="form-label text-secondary">Deskripsi Gambar Album</label>
                <textarea name="prompt" rows="4" class="form-control"
                    placeholder="Contoh: Pemandangan kota futuristik saat senja dengan robot bermain gitar, gaya cyberpunk"></textarea>
            </div>

            <!-- Visual Style -->
            <div class="mb-4">
                <label class="form-label text-secondary mb-2">Gaya Visual</label>
                <div class="d-flex flex-wrap gap-2">
                    <input type="radio" class="btn-check" name="style" id="realistic" value="Fotorealistik">
                    <label class="btn btn-outline-light btn-sm rounded-pill" for="realistic">Fotorealistik</label>

                    <input type="radio" class="btn-check" name="style" id="fantasy" value="Fantasi">
                    <label class="btn btn-outline-light btn-sm rounded-pill" for="fantasy">Fantasi</label>

                    <input type="radio" class="btn-check" name="style" id="scifi" value="Sci-Fi">
                    <label class="btn btn-outline-light btn-sm rounded-pill" for="scifi">Sci-Fi</label>

                    <input type="radio" class="btn-check" name="style" id="minimal" value="Minimalis">
                    <label class="btn btn-outline-light btn-sm rounded-pill" for="minimal">Minimalis</label>

                    <input type="radio" class="btn-check" name="style" id="abstract" value="Abstrak">
                    <label class="btn btn-outline-light btn-sm rounded-pill" for="abstract">Abstrak</label>

                    <input type="radio" class="btn-check" name="style" id="vapor" value="Vaporwave">
                    <label class="btn btn-outline-light btn-sm rounded-pill" for="vapor">Vaporwave</label>

                    <input type="radio" class="btn-check" name="style" id="retro" value="Retro">
                    <label class="btn btn-outline-light btn-sm rounded-pill" for="retro">Retro</label>

                    <input type="radio" class="btn-check" name="style" id="gothic" value="Gothic">
                    <label class="btn btn-outline-light btn-sm rounded-pill" for="gothic">Gothic</label>

                    <input type="radio" class="btn-check" name="style" id="popart" value="Pop Art">
                    <label class="btn btn-outline-light btn-sm rounded-pill" for="popart">Pop Art</label>

                    <input type="radio" class="btn-check" name="style" id="anime" value="Anime">
                    <label class="btn btn-outline-light btn-sm rounded-pill" for="anime">Anime</label>
                </div>
            </div>

            <!-- Submit -->
            <div class="text-center">
                <button type="submit" class="btn btn-amora px-5 py-2 rounded-pill">
                    ✨ Generate Gambar Album (100 Kredit)
                </button>
            </div>

            <!-- Result Mock -->
            <div class="mt-4 text-center">
                <label class="form-label text-secondary">Hasil Gambar (Mock):</label>
                <div class="mt-2 bg-dark rounded-3 p-3">
                    <div class="text-secondary small">Preview akan muncul di sini</div>
                </div>
            </div>

        </form>
    </div>
</div>
```

</div>
@endsection
