@extends('layouts.layout')

@section('body')
<div class="flex min-h-screen">

    {{-- Sidebar User --}}
    @include('partials.sidebar-user')

    <div class="flex-1 p-6">
        @include('partials.navbar-user')
        @yield('content')
    </div>

</div>
@endsection
