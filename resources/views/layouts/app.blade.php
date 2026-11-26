<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $profile['name'] . ' — Portofolio')</title>
    <meta name="description" content="{{ $profile['summary'] }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
</head>
<body>
    <header class="nav">
        <div class="container nav-inner">
            <a href="{{ route('home') }}" class="brand">{{ $profile['name'] }}</a>
            <nav class="nav-links">
                <a href="{{ route('home') }}#pendidikan">Pendidikan</a>
                <a href="{{ route('home') }}#pengalaman">Pengalaman</a>
                <a href="{{ route('home') }}#organisasi">Organisasi</a>
                <a href="{{ route('home') }}#keahlian">Keahlian</a>
                <a href="{{ route('home') }}#kontak" class="nav-cta">Kontak</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer" id="kontak">
        <div class="container footer-inner">
            <div>
                <h2 class="footer-title">Mari terhubung.</h2>
                <p class="muted">Terbuka untuk peluang kerja dan kolaborasi.</p>
            </div>
            <ul class="contact-list">
                <li><span>Email</span><a href="mailto:{{ $profile['email'] }}">{{ $profile['email'] }}</a></li>
                <li><span>Telepon</span><a href="tel:{{ $profile['phone'] }}">{{ $profile['phone'] }}</a></li>
                <li><span>LinkedIn</span><a href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener">farhan-firmansyah</a></li>
                <li><span>Lokasi</span>{{ $profile['location'] }}</li>
            </ul>
        </div>
        <div class="container copyright">&copy; {{ date('Y') }} {{ $profile['name'] }}</div>
    </footer>
</body>
</html>
