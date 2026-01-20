@extends('layouts.app')

@section('title', 'Analisis Sentimen Musik')

@section('content')
<div class="min-h-screen bg-[#F4FAEC] flex items-center justify-center px-4">
    <div class="w-full max-w-2xl text-center">

        {{-- Judul --}}
        <h1 class="text-3xl font-semibold text-green-600 mb-2">
            Amora: Analisis Sentimen Musik
        </h1>
        <p class="text-slate-600 mb-8 text-sm">
            Ketik potongan lirik atau komentar tentang lagu, lalu lihat analisis emosionalnya.
        </p>

        {{-- Form --}}
        <form method="POST" action="#" cla
