@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
    <div class="w-full max-w-md bg-slate-900/80 rounded-2xl shadow-2xl p-8 text-white">
        <h1 class="text-center text-3xl font-bold tracking-widest text-blue-400 mb-2">AMORA</h1>
        <p class="text-center text-lg font-semibold mb-8">Masuk ke Akun Anda</p>

        @if(session('error'))
            <div class="mb-4 rounded-lg bg-red-500/20 border border-red-500 text-red-300 px-4 py-3 text-sm">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div>
                <label class="block text-sm mb-1 text-slate-300">Alamat Email</label>
                <input type="email" name="email" required
                    placeholder="contoh@domain.com"
                    class="w-full rounded-xl bg-slate-800 border border-slate-700 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm mb-1 text-slate-300">Password</label>
                <input type="password" name="password" required
                    placeholder="Masukkan password Anda"
                    class="w-full rounded-xl bg-slate-800 border border-slate-700 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="text-right">
                <a href="#" class="text-sm text-blue-400 hover:underline">Lupa Password?</a>
            </div>

            <button type="submit"
                    class="w-full mt-4 bg-blue-500 hover:bg-blue-600 transition rounded-xl py-3 font-semibold">
                Masuk
            </button>
        </form>

        <p class="text-center text-sm text-slate-400 mt-6">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-blue-400 hover:underline">Daftar di sini</a>
        </p>
    </div>
</div>
@endsection
