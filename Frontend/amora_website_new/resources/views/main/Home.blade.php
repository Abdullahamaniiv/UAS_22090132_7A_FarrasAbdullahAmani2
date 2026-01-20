@extends('layouts.app')

@section('title', 'AMORA - AI Music Generator')

@section('content')
<section class="min-h-screen flex flex-col justify-center items-center text-center px-6 max-w-7xl mx-auto">

    <p class="text-slate-400 mb-4">
        Bikin musikmu dengan gampang pakai AI Music Generator gratis tanpa biaya dari Amora
    </p>

    <h1 class="text-4xl md:text-6xl font-bold leading-tight max-w-4xl">
        AI Music Generator gratis<br>
        dari <span class="text-blue-500">teks sesuai dengan mood kamu</span><br>
        by Amora
    </h1>

    <a href="{{ route('tools.music') }}"
        class="mt-10 inline-block bg-blue-600 hover:bg-blue-700 transition px-8 py-3 rounded-xl font-semibold">
        Bikin Musikmu Yuk!
    </a>

</section>

<section class="py-24 bg-[#0e1628]">
    <h2 class="text-center text-3xl font-semibold mb-16">
        Mengapa Memilih AMORA?
    </h2>

    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 px-6">

        <div class="bg-[#111b30] rounded-2xl p-8 text-center">
            <h3 class="text-xl font-semibold mb-3">Cepat & Instan</h3>
            <p class="text-slate-400 text-sm">
                Hasilkan trek berkualitas hanya dalam hitungan detik.
            </p>
        </div>

        <div class="bg-[#111b30] rounded-2xl p-8 text-center">
            <h3 class="text-xl font-semibold mb-3">Sesuai Mood</h3>
            <p class="text-slate-400 text-sm">
                AI memahami emosi di balik teks kamu.
            </p>
        </div>

        <div class="bg-[#111b30] rounded-2xl p-8 text-center">
            <h3 class="text-xl font-semibold mb-3">Gratis Digunakan</h3>
            <p class="text-slate-400 text-sm">
                Mulai berkarya tanpa biaya sepeser pun.
            </p>
        </div>

    </div>
</section>
@endsection
