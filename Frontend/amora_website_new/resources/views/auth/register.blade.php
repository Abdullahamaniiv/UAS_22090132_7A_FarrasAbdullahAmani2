@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
    <div class="w-full max-w-md bg-slate-900/80 rounded-2xl shadow-2xl p-8 text-white">
        <h1 class="text-center text-3xl font-bold tracking-widest text-blue-400 mb-2">AMORA</h1>
        <p class="text-center text-lg font-semibold mb-8">Buat Akun Baru</p>

        <form action="{{ route('registration') }}" method="POST">
            <a href="{{ route('login') }}">
                <button type="button"
                        class="w-full mb-6 flex items-center justify-center bg-slate-800 hover:bg-slate-700 transition rounded-xl py-3 font-semibold">
                    <img src="{{ asset('images/google-icon.svg') }}" alt="Google Icon" class="w-5 h-5 mr-3">
                    Daftar dengan Google
                </button>
            @csrf
            <div>
                <label class="block text-sm mb-1 text-slate-300">Nama Lengkap</label>
                <input type="text" name="name" required
                    placeholder="Masukkan nama lengkap Anda"
                    class="w-full rounded-xl bg-slate-800 border border-slate-700 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm mb-1 text-slate-300">Alamat Email</label>
                <input type="email" name="email" required
                    placeholder="contoh@domain.com"
                    class="w-full rounded-xl bg-slate-800 border border-slate-700 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm mb-1 text-slate-300">Password</label>
                <input type="password" name="password" required minlength="6"
                    placeholder="Buat password (min. 6 karakter)"
                    class="w-full rounded-xl bg-slate-800 border border-slate-700 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm mb-1 text-slate-300">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required
                    placeholder="Ulangi password Anda"
                    class="w-full rounded-xl bg-slate-800 border border-slate-700 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <button type="submit"
                    class="w-full mt-6 bg-blue-500 hover:bg-blue-600 transition rounded-xl py-3 font-semibold">
                Daftar Akun
            </button>
        </form>

        <p class="text-center text-sm text-slate-400 mt-6">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-blue-400 hover:underline">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
