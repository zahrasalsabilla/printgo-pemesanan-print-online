<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'PrintGo') - PrintGo</title>
    <link rel="stylesheet" href="{{ asset('css/printgo.css') }}">
</head>
<body>
<header class="nav">
    <div class="wrap">
        <a href="{{ route('home') }}" class="logo">Print<span>Go</span></a>
        <nav>
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('pesan') }}">Pesan</a>
            <a href="{{ route('status') }}">Cek Status</a>
            @auth
                <a href="{{ route('admin.pesanan') }}">Admin</a>
            @else
                <a href="{{ route('login') }}">Login Admin</a>
            @endauth
        </nav>
    </div>
</header>

<main class="wrap">
    @if (session('sukses'))
        <div class="alert ok">{{ session('sukses') }}</div>
    @endif
    @yield('isi')
</main>

<footer>&copy; {{ date('Y') }} PrintGo - Jasa print online</footer>
@stack('script')
</body>
</html>