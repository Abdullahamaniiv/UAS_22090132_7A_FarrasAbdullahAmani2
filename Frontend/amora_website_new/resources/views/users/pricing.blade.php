@extends('layouts.user')

@section('title', 'Paket Berlangganan')

@section('content')
<div class="min-h-screen bg-[#0F1B2D] text-white px-6 py-20">

    {{-- Header --}}
    <div class="max-w-6xl mx-auto text-center mb-16">
        <h1 class="text-4xl font-bold mb-4">
            Rencanakan Kualitas Album Anda
        </h1>
        <p class="text-slate-300 max-w-2xl mx-auto">
            Pilih paket yang paling sesuai dengan kebutuhan kreasi musik dan visual Anda.
        </p>

        {{-- Toggle --}}
        <div class="mt-8 flex justify-center items-center gap-4 text-sm">
            <span class="text-white font-medium">Bulanan</span>
            <span class="text-slate-400">Tahunan</span>
            <span class="ml-2 bg-red-500 text-xs px-2 py-1 rounded-full font-semibold">
                Hemat!
            </span>
        </div>
    </div>

    {{-- Cards --}}
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        {{-- Gratis --}}
        <div class="bg-[#13233A] rounded-3xl p-6 border border-white/10">
            <h3 class="text-xl font-semibold mb-1">Gratis</h3>
            <p class="text-slate-400 text-sm mb-6">
                Mulai bereksperimen dengan AI.
            </p>

            <p class="text-3xl font-bold mb-6">Gratis</p>

            <ul class="space-y-3 text-sm text-slate-300 mb-6">
                <li>⏱️ Durasi generate: 5 menit</li>
                <li>⚡ Batas generate: 100 kali</li>
                <li>⬇️ Simpan & download: maks. 50 lagu</li>
            </ul>

            <button class="w-full py-3 rounded-xl border border-white/20 hover:bg-white/10 transition">
                Mulai Gratis
            </button>
        </div>

        {{-- Pro --}}
        <div class="bg-[#13233A] rounded-3xl p-6 border border-white/10">
            <h3 class="text-xl font-semibold mb-1 flex items-center gap-2">
                💎 Pro
            </h3>
            <p class="text-slate-400 text-sm mb-6">
                Sempurna untuk musisi independen.
            </p>

            <p class="text-3xl font-bold mb-6">
                Rp 10.000 <span class="text-sm text-slate-400">/ bulan</span>
            </p>

            <ul class="space-y-3 text-sm text-slate-300 mb-6">
                <li>⏱️ Durasi generate: 8 menit</li>
                <li>⚡ Batas generate: 1.000 kali</li>
                <li>⬇️ Simpan & download: maks. 100 lagu</li>
                <li>✅ Analisis mood lebih akurat</li>
            </ul>

            <button class="w-full py-3 rounded-xl bg-white text-black font-medium hover:bg-slate-200 transition">
                Daftar Bulanan
            </button>
        </div>

        {{-- Ultra --}}
        <div class="bg-gradient-to-b from-[#1B2F4D] to-[#13233A]
                    rounded-3xl p-6 border-2 border-blue-400 relative">

            <span class="absolute -top-3 left-1/2 -translate-x-1/2
                        bg-blue-500 text-xs px-3 py-1 rounded-full font-semibold">
                PALING POPULER
            </span>

            <h3 class="text-xl font-semibold mb-1 flex items-center gap-2 mt-4">
                👑 Ultra
            </h3>
            <p class="text-slate-300 text-sm mb-6">
                Kekuatan penuh untuk label kecil.
            </p>

            <p class="text-3xl font-bold mb-6">
                Rp 50.000 <span class="text-sm text-slate-300">/ bulan</span>
            </p>

            <ul class="space-y-3 text-sm text-slate-200 mb-6">
                <li>⏱️ Durasi generate: 15 menit</li>
                <li>⚡ Batas generate: 5.000 kali</li>
                <li>⬇️ Simpan & download: tanpa batas</li>
                <li>✅ Playlist pribadi</li>
                <li>✅ Analisis mood lebih dalam</li>
            </ul>

            <button class="w-full py-3 rounded-xl bg-blue-500 hover:bg-blue-600 transition font-semibold">
                Daftar Bulanan
            </button>
        </div>

        {{-- Premium --}}
        <div class="bg-[#13233A] rounded-3xl p-6 border border-white/10">
            <h3 class="text-xl font-semibold mb-1 flex items-center gap-2">
                💰 Premium
            </h3>
            <p class="text-slate-400 text-sm mb-6">
                Tier tertinggi untuk agensi & profesional.
            </p>

            <p class="text-3xl font-bold mb-6">
                Rp 100.000 <span class="text-sm text-slate-400">/ bulan</span>
            </p>

            <ul class="space-y-3 text-sm text-slate-300 mb-6">
                <li>⏱️ Durasi generate: hingga 5 jam</li>
                <li>⚡ Batas generate: 10.000 kali</li>
                <li>⬇️ Simpan & download: tanpa batas</li>
                <li>🚀 Full AI Music Generation</li>
                <li>🎧 Mode “Deep Mood”</li>
            </ul>

            <button class="w-full py-3 rounded-xl bg-white text-black font-medium hover:bg-slate-200 transition">
                Daftar Bulanan
            </button>
        </div>

    </div>
</div>
@endsection
