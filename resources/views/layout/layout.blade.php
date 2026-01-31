<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    @vite(['resources/js/app.js', 'resources/css/app.scss'])
    <style>
        :root {
            --primary-color: #1e3a5f;
            --secondary-color: #2d5a7b;
            --accent-orange: #ff8c2b;
            --teal-color: #2d8a8a;
        }

        .bg-primary-custom {
            background-color: var(--primary-color) !important;
        }

        .bg-secondary-custom {
            background-color: var(--secondary-color) !important;
        }

        .bg-teal-custom {
            background-color: var(--teal-color) !important;
        }

        .text-accent {
            color: var(--accent-orange) !important;
        }

        .bg-accent {
            background-color: var(--accent-orange) !important;
        }

        .btn-outline-accent {
            border-color: var(--accent-orange) !important;
            color: var(--accent-orange) !important;
        }

        .btn-outline-accent:hover {
            background-color: var(--accent-orange) !important;
            color: white !important;
        }

        .navbar-custom {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%) !important;
        }
    </style>
</head>
<body>
    @include('layout.navbar')
    <div class="container">
        @yield('container')
    </div>
    @include('layout.footer')
</body>
</html>
