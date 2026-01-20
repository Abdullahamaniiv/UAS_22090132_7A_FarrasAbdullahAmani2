{{-- resources/views/lyrics-editor.blade.php --}}
@extends('layouts.app')

@section('title', 'Tulis Lirik Lagu')

@section('content')
<div class="min-h-screen flex items-start justify-center bg-gradient-to-b from-indigo-600 via-indigo-800 to-slate-900 py-16 px-4">
    <div class="w-full max-w-3xl text-center">
        {{-- Header --}}
        <h1 class="text-3xl font-bold text-white mb-2">
            🎵 Tulis Lirik Lagu
        </h1>
        <p class="text-indigo-200 mb-8">
            Biarkan kata-katamu beresonansi dan menjadi musiknya sendiri.
        </p>

        {{-- Editor Card --}}
        <div class="bg-white/10 backdrop-blur-md rounded-xl shadow-xl border border-white/20 p-6 text-left">
            <form method="POST" action="#">
                @csrf

                {{-- Textarea --}}
                <textarea
                    name="lyrics"
                    rows="10"
                    class="w-full bg-transparent text-white placeholder-indigo-200 resize-none outline-none border-none focus:ring-0"
                    placeholder="Mulai menulis lirikmu di sini..."
                ></textarea>

                {{-- Footer --}}
                <div class="mt-4 flex items-center justify-between">
                    <button
                        type="submit"
                        class="px-5 py-2 rounded-lg bg-indigo-500 hover:bg-indigo-600 text-white font-semibold transition"
                    >
                        Simpan Lirik
                    </button>

                    <span class="text-sm text-indigo-200 italic">
                        Hadirkan emosi dalam setiap baitnya.
                    </span>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
