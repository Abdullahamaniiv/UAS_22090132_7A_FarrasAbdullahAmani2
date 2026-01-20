@extends('layouts.layout')

@section('body')
    {{-- Navbar Landing --}}
    @include('partials.navbar-public')

    <main class="min-h-screen">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('partials.footer')
@endsection
