@extends('layouts.app')

@section('title', 'Generator Musik AI')

@section('content')
<div class="container d-flex align-items-center justify-content-center" style="min-height:85vh">
    <div class="w-100" style="max-width: 720px">

        <!-- Title -->
        <div class="text-center mb-4">
            <h2 class="fw-semibold">
                🎵 Generator Musik AI
            </h2>
            <hr class="mx-auto mt-3" style="width:220px; border-top:2px solid #38bdf8; opacity:.8">
        </div>

        <!-- Card -->
        <div class="auth-card p-4">
            <form action="#" method="POST">
                @csrf

                <!-- Prompt -->
                <div class="mb-4">
                    <label class="form-label text-secondary">Deskripsikan Musik Anda (Maks. 500 Karakter)</label>
                    <textarea name="prompt" rows="5" maxlength="500" class="form-control"
                            placeholder="Contoh: Lagu pop ceria tentang hujan di malam hari, dengan tempo cepat, suara synth '80-an, dan solo gitar rock melankolis."></textarea>
                    <div class="text-end mt-1 small text-muted">0 / 500</div>
                </div>

                <!-- Options -->
                <div class="row g-4 mb-4">

                    <!-- Preferences -->
                    <div class="col-md-6">
                        <label class="form-label text-secondary mb-2">Preferensi Output</label>

                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="instrumental" name="instrumental">
                            <label class="form-check-label" for="instrumental">Instrumental Saja</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="draft" name="draft">
                            <label class="form-check-label" for="draft">Simpan sebagai Draft Pribadi</label>
                        </div>
                    </div>

                    <!-- Genre -->
                    <div class="col-md-6">
                        <label class="form-label text-secondary mb-2">Genre</label>
                        <div class="d-flex flex-wrap gap-2">
                            <input type="radio" class="btn-check" name="genre" id="avant" value="Avant Garde">
                            <label class="btn btn-outline-light btn-sm rounded-pill" for="avant">Avant Garde</label>

                            <input type="radio" class="btn-check" name="genre" id="baroque" value="Baroque Opera">
                            <label class="btn btn-outline-light btn-sm rounded-pill" for="baroque">Baroque Opera</label>
                        </div>
                    </div>

                </div>

                <!-- Submit -->
                <div class="text-center">
                    <button type="submit" class="btn btn-amora px-5 py-2 rounded-pill">
                        ▶ Generate Musik (100 Kredit)
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Counter Script -->
<script>
    const textarea = document.querySelector('textarea[name="prompt"]');
    const counter = document.querySelector('.text-muted');

    textarea.addEventListener('input', () => {
        counter.textContent = `${textarea.value.length} / 500`;
    });
</script>
@endsection
