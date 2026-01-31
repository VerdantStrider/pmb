<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top py-3 shadow"
    style="background: linear-gradient(135deg, #1e3a5f 0%, #2d5a7b 100%);">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center fw-bold fs-4" href="#" style="color: white;">
            <img src="{{ asset('images/65bg.png') }}" alt="Logo" class="me-2" style="width: 40px; height: 40px;">
            Universitas Nusantara
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            style="border-color: rgba(255,255,255,0.5);">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="ms-auto d-flex align-items-center gap-3">
                @if (Auth::check())
                    <div class="dropdown">
                        <button class="btn dropdown-toggle " type="button" data-bs-toggle="dropdown" style="background: #2d5a7b"
                            aria-expanded="false">
                            {{ Auth::user()->first_name }}
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('logout') }}">Logout</a></li>
                        </ul>
                    </div>
                @else
                    {{-- Login button --}}
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-4 fw-semibold"
                        style="background-color: #ff8c2b; border-color: #ff8c2b; color: white;">
                        Login
                    </a>
                    {{-- Register Button --}}
                    <a href="{{ route('register') }}" class="btn btn-sm px-4 fw-semibold"
                        style="background-color: #ff8c2b; border-color: #ff8c2b; color: white;">
                        Register
                    </a>
            </div>
            @endif
        </div>
    </div>
</nav>
