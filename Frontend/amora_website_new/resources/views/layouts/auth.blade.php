@extends('layouts.layout')

@section('body')
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-purple-900 to-black">
        <div class="w-full max-w-md">
            @yield('content')
        </div>
    </div>
@endsection
