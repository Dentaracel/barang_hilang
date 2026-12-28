<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Barang Hilang')</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    <link rel="preload" as="image" href="{{ asset('images/bg-pattern.jpg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .auth-box {
            background: rgb(255 255 255 / 0.94);
            border: 1.8px solid #111827;
            border-radius: 24px 20px 26px 18px / 20px 24px 18px 26px;
            box-shadow: 5px 6px 0 rgb(17 24 39 / 0.10), 0 16px 36px rgb(8 31 92 / 0.08);
        }
        .auth-box .input {
            border: 1.6px solid #111827;
            background: #FFFFFF;
        }
        .auth-box .input:hover,
        .auth-box .input:focus {
            border-color: #111827;
            box-shadow: 0 0 0 3px rgb(51 78 172 / 0.16);
        }
        .auth-box .btn {
            border: 1.8px solid #111827;
            box-shadow: 3px 4px 0 rgb(17 24 39 / 0.14);
        }
        .auth-box .btn-google {
            border: 1.6px solid #111827;
            box-shadow: 2px 3px 0 rgb(17 24 39 / 0.08);
        }
        .auth-box .btn-google:hover {
            background: #F7F2EB;
            border-color: #111827;
        }
    </style>
</head>
<body style="position:relative;isolation:isolate;">
    <div aria-hidden="true" style="position:fixed;inset:0;z-index:-2;pointer-events:none;background:#FFF9F0 url('{{ asset('images/bg-pattern.jpg') }}') center / cover no-repeat;opacity:0.24;filter:saturate(0.55);"></div>
    <main class="auth-page">
        @yield('content')
    </main>
</body>
</html>