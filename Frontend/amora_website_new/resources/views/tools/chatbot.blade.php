@extends('layouts.app')

@section('title', 'Chatbot')

@section('content')
<div class="min-h-screen bg-[#F4FAEC] flex items-center justify-center px-4">
    <div class="w-full max-w-3xl">

        {{-- Header Bot --}}
        <div class="flex items-center gap-3 mb-6">
            <div class="w-12 h-12 rounded-full bg-green-500 flex items-center justify-center text-white text-xl">
                🎧
            </div>
            <div>
                <h2 class="text-lg font-semibold text-slate-800">
                    Amora Chatbot
                </h2>
                <p class="text-sm text-slate-500">
                    Asisten Musik Pintar
                </p>
            </div>
        </div>

        {{-- Chat Container --}}
        <div class="bg-white rounded-2xl shadow-lg border border-green-200 flex flex-col h-[480px]">

            {{-- Chat Area --}}
            <div class="flex-1 p-6 space-y-4 overflow-y-auto bg-green-50">

                {{-- Bot Message --}}
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-full bg-green-500 flex items-center justify-center text-white">
                        🎵
                    </div>
                    <div class="bg-green-100 text-green-900 px-4 py-3 rounded-2xl max-w-lg text-sm leading-relaxed">
                        Hai! Aku Amora, asisten musikmu.
                        Ingin aku bantu carikan lagu sesuai mood kamu hari ini?
                    </div>
                </div>

                {{-- User Message (contoh, siap di-loop nanti) --}}
                {{--
                <div class="flex items-start gap-3 justify-end">
                    <div class="bg-white border border-green-300 px-4 py-3 rounded-2xl max-w-lg text-sm text-slate-800">
                        Aku lagi pengen lagu yang tenang.
                    </div>
                </div>
                --}}

            </div>

            {{-- Input Area --}}
            <form method="POST" action="#" class="p-4 border-t bg-white flex items-center gap-3">
                @csrf
                <input
                    type="text"
                    name="message"
                    placeholder="Ketik pesan kamu di sini..."
                    class="flex-1 px-4 py-3 rounded-full border border-green-300 focus:outline-none focus:ring-2 focus:ring-green-400"
                >
                <button
                    type="submit"
                    class="w-11 h-11 rounded-full bg-green-500 hover:bg-green-600 text-white flex items-center justify-center transition"
                >
                    ➤
                </button>
            </form>
        </div>

        {{-- Footer Note --}}
        <p class="text-center text-xs text-slate-400 mt-4">
            Amora adalah asisten AI, bukan manusia sungguhan.
        </p>
    </div>
</div>
@endsection
