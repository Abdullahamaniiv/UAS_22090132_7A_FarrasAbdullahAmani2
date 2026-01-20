@extends('layouts.app')

@section('title', 'Stem Separator')

@section('content')

<div class="container d-flex align-items-center justify-content-center" style="min-height:85vh">
    <div class="w-100" style="max-width: 720px">

```
    <!-- Title -->
    <div class="text-center mb-4">
        <h2 class="fw-semibold">🎚️ Pemisah Suara Multi-Track</h2>
        <p class="text-secondary mb-2">(Stem Separation)</p>
        <hr class="mx-auto mt-3" style="width:260px; border-top:2px solid #38bdf8; opacity:.8">
    </div>

    <!-- Card -->
    <div class="auth-card p-4">
        <form action="#" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Upload Audio -->
            <div class="mb-4">
                <label class="form-label text-secondary">Unggah File Audio</label>
                <div class="border border-dashed rounded-3 p-4 text-center text-secondary" style="cursor:pointer">
                    <input type="file" name="audio" accept="audio/*" class="form-control d-none" id="audioInput">
                    <label for="audioInput" class="w-100 h-100" style="cursor:pointer">
                        ⬆️ Tarik & Lepas File Audio, atau Klik untuk Memilih
                    </label>
                </div>
            </div>

            <!-- Stem Selection -->
            <div class="mb-4">
                <label class="form-label text-secondary mb-2">Pilih Stem untuk Dipisahkan</label>
                <div class="d-flex flex-wrap gap-2">
                    <input type="checkbox" class="btn-check" id="vocal" name="stems[]" value="vocal">
                    <label class="btn btn-outline-light btn-sm rounded-pill" for="vocal">Vokal</label>

                    <input type="checkbox" class="btn-check" id="drum" name="stems[]" value="drum">
                    <label class="btn btn-outline-light btn-sm rounded-pill" for="drum">Drum</label>

                    <input type="checkbox" class="btn-check" id="bass" name="stems[]" value="bass">
                    <label class="btn btn-outline-light btn-sm rounded-pill" for="bass">Bass</label>

                    <input type="checkbox" class="btn-check" id="melody" name="stems[]" value="melody">
                    <label class="btn btn-outline-light btn-sm rounded-pill" for="melody">Piano / Melodi</label>

                    <input type="checkbox" class="btn-check" id="other" name="stems[]" value="other">
                    <label class="btn btn-outline-light btn-sm rounded-pill" for="other">Instrumen Lain</label>
                </div>
            </div>

            <!-- Submit -->
            <div class="text-center mb-3">
                <button type="submit" class="btn btn-amora px-5 py-2 rounded-pill" disabled id="submitBtn">
                    🎛️ Pisahkan Stem (3 Jalur)
                </button>
            </div>

            <!-- Result -->
            <div class="mt-4">
                <label class="form-label text-secondary">Hasil Pemisahan (Mock):</label>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item bg-transparent text-light d-flex justify-content-between align-items-center">
                        Vokal.wav <a href="#" class="text-info">⬇️</a>
                    </li>
                    <li class="list-group-item bg-transparent text-light d-flex justify-content-between align-items-center">
                        Drum.wav <a href="#" class="text-info">⬇️</a>
                    </li>
                    <li class="list-group-item bg-transparent text-light d-flex justify-content-between align-items-center">
                        Bass.wav <a href="#" class="text-info">⬇️</a>
                    </li>
                    <li class="list-group-item bg-transparent text-light d-flex justify-content-between align-items-center">
                        Melodi.wav <a href="#" class="text-info">⬇️</a>
                    </li>
                </ul>
            </div>
        </form>
    </div>
</div>
```

</div>

<script>
    const audioInput = document.getElementById('audioInput');
    const submitBtn = document.getElementById('submitBtn');

    audioInput.addEventListener('change', () => {
        submitBtn.disabled = !audioInput.files.length;
    });
</script>

@endsection
