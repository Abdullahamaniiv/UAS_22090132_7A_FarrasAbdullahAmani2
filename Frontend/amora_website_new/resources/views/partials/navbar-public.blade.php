<nav class="w-full absolute top-0 left-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-6 flex justify-between items-center">

        {{-- LOGO --}}
        <a href="/" class="text-2xl font-bold text-white">
            AMORA
        </a>

        {{-- MENU --}}
        <div class="hidden md:flex items-center gap-8 text-sm font-medium">

            <a href="#features" class="text-slate-300 hover:text-white transition">
                Features
            </a>

            <a href="#pricing" class="text-slate-300 hover:text-white transition">
                Pricing
            </a>

            @auth
                <a href="/music" class="text-blue-400 hover:text-blue-500">
                    Dashboard
                </a>
            @else
                <a href="/login" class="text-slate-300 hover:text-white transition">
                    Login
                </a>

                <a href="/register"
                class="bg-blue-600 hover:bg-blue-700 transition px-5 py-2 rounded-xl text-white">
                    Register
                </a>
            @endauth
        </div>

    </div>
</nav>
