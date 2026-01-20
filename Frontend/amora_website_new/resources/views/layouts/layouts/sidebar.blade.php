@php
    $isAdmin = request()->is('admin*');
@endphp

<div class="sidebar bg-dark text-white position-fixed h-100" style="width:250px">
    <div class="p-3 d-flex flex-column h-100">

        @if($isAdmin)
            {{-- ================= ADMIN MENU ================= --}}
            <h5 class="text-center mb-4 fw-bold">Admin Panel</h5>

            <nav class="nav flex-column gap-1">
                <a href="{{ route('admin.dashboard') }}" class="nav-link text-white">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>

                <a href="{{ route('admin.profile') }}" class="nav-link text-white">
                    <i class="bi bi-person me-2"></i> Profile
                </a>

                <form action="/logout" method="POST" class="mt-2">
                    @csrf
                    <button class="nav-link text-white btn btn-link text-start w-100">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </button>
                </form>
            </nav>

        @else
            {{-- ================= USER MENU ================= --}}
            <h5 class="text-center mb-4 fw-bold">User Area</h5>

            <nav class="nav flex-column gap-1">
                <a href="{{ route('user.dashboard') }}" class="nav-link text-white">
                    <i class="bi bi-house me-2"></i> Dashboard
                </a>

                <a href="{{ route('user.profile') }}" class="nav-link text-white">
                    <i class="bi bi-person me-2"></i> Profile
                </a>

                <a href="{{ route('user.subscription') }}" class="nav-link text-white">
                    <i class="bi bi-credit-card me-2"></i> Langganan
                </a>

                <form action="/logout" method="POST" class="mt-2">
                    @csrf
                    <button class="nav-link text-white btn btn-link text-start w-100">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </button>
                </form>
            </nav>
        @endif

        <div class="mt-auto text-center small text-secondary">
            © {{ date('Y') }} Amora Studio
        </div>

    </div>
</div>
