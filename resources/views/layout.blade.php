<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Portfolio')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS Custom -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/experience.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tentang.css') }}">
    <link rel="stylesheet" href="{{ asset('css/skill.css') }}">
    <link rel="stylesheet" href="{{ asset('css/project.css') }}">
</head>
<body>
    {{-- Navbar --}}
    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    {{-- Footer (opsional, tidak error meskipun file tidak ada) --}}
    @includeIf('partials.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS -->
    <script src="{{ asset('js/animasi.js') }}"></script>
    <script src="{{ asset('js/opsi.js') }}"></script>
    <script src="{{ asset('js/gaya.js') }}"></script>
    <script src="{{ asset('js/skill.js') }}"></script>
</body>
</html>
