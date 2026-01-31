<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Register Page')</title>
    @vite(['resources/js/app.js', 'resources/css/app.scss'])
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100" style="background-color: #f5f3f0; padding: 20px;">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <!-- LEBAR MAKSIMAL: container-fluid + col-xxl-10 -->
            <div class="col-12 col-xl-11 col-xxl-10">
                <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 30px; min-height: 550px; width: 100%;">
                    <div class="row g-0 h-100">
                        <!-- Left Side - 45% width -->
                        <div class="col-lg-5 d-none d-lg-block position-relative">
                            <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(135deg, #1e3a5f 0%, #2d5a7b 100%);"></div>
                            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center p-5" style="z-index: 2;">
                                <div>
                                    <h1 class="display-4 fw-bold mb-3" style="color: #ff8c2b;">Let's Get<br>Started!</h1>
                                    <p class="fs-4 text-white" style="opacity: 0.85;">Create your account and join our community today</p>
                                </div>
                            </div>
                        </div>

                        <!-- Right Side - 55% width (lebih lebar) -->
                        <div class="col-lg-7" style="background-color: #2c3e50;">
                            <div class="h-100 d-flex flex-column justify-content-center p-4 p-md-5 p-lg-5">
                                <h2 class="fw-bold mb-4" style="color: white; font-size: 32px;">Create Account</h2>

                                <form id="registerForm" method="POST" action="{{ route('register.post') }}">
                                    @csrf
                                    @method('POST')

                                    @if ($errors->any())
                                    <div class="alert alert-danger mb-4" style="border-radius: 8px;">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    @endif

                                    <!-- 2 Kolom untuk First & Last Name -->
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label mb-2" style="color: white; font-size: 13px; font-weight: 600; text-transform: uppercase;">First Name</label>
                                            <input type="text" class="form-control" name="first_name"
                                                   placeholder="Enter your first name" required
                                                   style="border: 1px solid #34495e; border-radius: 8px; padding: 12px 14px; background: white; color: #333;">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label mb-2" style="color: white; font-size: 13px; font-weight: 600; text-transform: uppercase;">Last Name</label>
                                            <input type="text" class="form-control" name="last_name"
                                                   placeholder="Enter your last name" required
                                                   style="border: 1px solid #34495e; border-radius: 8px; padding: 12px 14px; background: white; color: #333;">
                                        </div>
                                    </div>

                                    <!-- Email -->
                                    <div class="mb-3">
                                        <label class="form-label mb-2" style="color: white; font-size: 13px; font-weight: 600; text-transform: uppercase;">Email</label>
                                        <input type="email" class="form-control" name="email"
                                               placeholder="Enter your email" required
                                               style="border: 1px solid #34495e; border-radius: 8px; padding: 12px 14px; background: white; color: #333;">
                                    </div>

                                    <!-- 2 Kolom untuk Password & Confirm Password -->
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <label class="form-label mb-2" style="color: white; font-size: 13px; font-weight: 600; text-transform: uppercase;">Password</label>
                                            <input type="password" class="form-control" name="password"
                                                   placeholder="Create password" required
                                                   style="border: 1px solid #34495e; border-radius: 8px; padding: 12px 14px; background: white; color: #333;">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label mb-2" style="color: white; font-size: 13px; font-weight: 600; text-transform: uppercase;">Confirm Password</label>
                                            <input type="password" class="form-control" name="password_confirmation"
                                                   placeholder="Confirm your password" required
                                                   style="border: 1px solid #34495e; border-radius: 8px; padding: 12px 14px; background: white; color: #333;">

                                        </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <button type="submit" class="btn w-100 py-3 fw-bold"
                                            style="background-color: #ff8c2b; border-color: #ff8c2b; color: white; border-radius: 8px; font-size: 16px;">
                                        Create Account
                                    </button>

                                    <!-- Login Link -->
                                    <div class="text-center mt-4">
                                        <p style="color: white; margin: 0;">
                                            Already have an account?
                                            <a href="{{ route('login') }}" style="color: #ff8c2b; font-weight: 600; text-decoration: none;">
                                                Login here
                                            </a>
                                        </p>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
