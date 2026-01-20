@extends('layouts.app')

@section('titles', 'Penghapus Vokal')

@section('content')

<div class="container d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="w-100" style="max-width: 600px;">
        <div class="text-center mb-4">
            <h2 class="fw-bold text-white">🔊 Penghapus Vokal (Karaoke Maker)</h2>
            <hr class="border-secondary w-75 mx-auto">
        </div>

```
    <div class="card bg-dark bg-opacity-50 border-0 rounded-4 p-4 auth-card text-white">
        <div class="mb-3">
            <label class="form-label text-secondary">Unggah File Audio</label>
            <div class="border border-secondary border-dashed rounded-3 p-4 text-center">
                <input type="file" class="form-control d-none" id="audioFile" accept="audio/mp3,audio/wav">
                <label for="audioFile" class="w-100" style="cursor:pointer;">
                    <div class="fs-2">⬆️</div>
                    <div class="small text-secondary">Tarik & Lepas File MP3/WAV, atau Klik untuk Memilih</div>
                </label>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label text-secondary">Opsi Output</label>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="instrumentalOnly">
                <label class="form-check-label" for="instrumentalOnly">
                    Dapatkan Hanya Instrumental
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="vocalOnly">
                <label class="form-check-label" for="vocalOnly">
                    Dapatkan Hanya Vokal
                </label>
            </div>
        </div>

        <div class="d-grid">
            <button class="btn btn-amora btn-lg text-white">
                ▶ Proses Penghapusan Vokal
            </button>
        </div>
    </div>
</div>
```

</div>
@endsection
