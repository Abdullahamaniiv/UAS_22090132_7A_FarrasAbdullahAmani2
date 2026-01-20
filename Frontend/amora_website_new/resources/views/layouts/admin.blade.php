@extends('layouts.layout')

@section('body')
<div class="flex min-h-screen bg-gray-900">

    {{-- Sidebar Admin --}}
    @include('partials.sidebar-admin')

    <div class="flex-1 p-6">
        @include('partials.navbar-admin')
        @yield('content')
    </div>

</div>
@endsection
