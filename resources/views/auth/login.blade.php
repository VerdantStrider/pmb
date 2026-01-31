<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Login Page')</title>
    @vite(['resources/js/app.js', 'resources/css/app.scss'])
</head>
<body>
<div class="d-flex align-items-center justify-content-center min-vh-100 bg-light p-3">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-xxl-8 col-xl-9 col-lg-10">
                <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 30px; height: 550px;">
                    <div class="row g-0 h-100">


                        <!-- LEFT SIDE - IMAGE -->
                        <div class="col-lg-6 position-relative h-100">
                            <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(135deg, #1e3a5f 0%, #2d5a7b 100%);"></div>
                            <div class="position-absolute top-0 start-0 w-100 h-100" style="background-image: url('{{ asset('images/2.jpg') }}'); background-size: cover; background-position: center right; opacity: 0.2;"></div>
                            <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(30,58,95,0.25); z-index: 1;"></div>
                            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center justify-content-lg-start" style="z-index: 2;">
                                <div class="p-4 p-lg-5">
                                    <h1 class="display-2 fw-bold mb-0" style="color: #ff8c2b; line-height: 1.2;">Welcome<br>Back!</h1>
                                </div>
                            </div>
                        </div>

                        <!-- RIGHT SIDE - FORM -->
                        <div class="col-lg-6 h-100" style="background: #2c3e50;">
                            <div class="p-4 p-md-5 p-lg-5 h-100 d-flex flex-column justify-content-center">
                                <div class="mb-4">
                                    <h1 class="display-4 fw-bold mb-2" style="color: white;">Login</h1>
                                    <p class="fs-5 fw-medium mb-0" style="color: #ff8c2b;">Please enter your details to login</p>
                                </div>

                                <form id="loginForm" method="POST" action="{{ route('login.post') }}">
                                    @csrf
                                    @method('POST')

                                    {{-- Error --}}
                                    @if ($errors->any())
                                    <div class="alert alert-danger mb-4" style="border-radius: 8px;">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    @endif

                                    <div class="mb-4">
                                        <label for="email" class="form-label fw-semibold text-uppercase small mb-2" style="color: white;">Email</label>
                                        <input type="email" class="form-control form-control-lg py-3 px-4" id="email" name="email" placeholder="Enter your email" required style="background-color: white; border-color: #34495e; color: #2c3e50;">
                                    </div>

                                    <div class="mb-4">
                                        <label for="password" class="form-label fw-semibold text-uppercase small mb-2" style="color: white;">Password</label>
                                        <input type="password" class="form-control form-control-lg py-3 px-4" id="password" name="password" placeholder="Enter your password" required style="background-color: white; border-color: #34495e; color: #2c3e50;">
                                    </div>

                                    <div class="mb-4 text-center">
                                        <p class="mb-0 fs-8" style="color: white;">
                                            Belum punya akun?
                                            <a href="{{ route('register') }}" style="color: #ff8c2b; font-weight: bold; text-decoration: none;" class="d-inline-flex align-items-center gap-2">
                                                <i class="bi bi-person-plus"></i> Daftar Akun Baru
                                            </a>
                                        </p>
                                    </div>

                                    <button type="submit" class="btn btn-lg w-100 py-3 fw-bold text-uppercase fs-5" style="background-color: #ff8c2b; border-color: #ff8c2b; color: white;">
                                        Login
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Hover effects for login button
    const loginBtn = document.querySelector('button[type="submit"]');
    if (loginBtn) {
        loginBtn.addEventListener('mouseenter', function() {
            this.style.backgroundColor = '#ff7a0f';
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 8px 20px rgba(255, 140, 43, 0.35)';
            this.style.transition = 'all 0.3s ease';
        });

        loginBtn.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '#ff8c2b';
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = 'none';
        });

        loginBtn.addEventListener('mousedown', function() {
            this.style.transform = 'translateY(0)';
        });
    }
</script>
</body>
</html>
