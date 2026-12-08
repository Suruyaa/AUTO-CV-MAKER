@php
    $useManifest = ! file_exists(public_path('hot')) && file_exists(public_path('build/manifest.json'));
    $manifest = $useManifest ? json_decode((string) file_get_contents(public_path('build/manifest.json')), true) : [];
    $basePath = rtrim(request()->getBasePath(), '/');
    $cssFile = $manifest['resources/css/app.css']['file'] ?? null;
    $jsFile = $manifest['resources/js/app.js']['file'] ?? null;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CVForge — Pembuat CV Otomatis')</title>
    <meta name="description" content="Buat CV profesional secara otomatis, live preview A4 real-time, pilih template ATS & modern, dan langsung unduh PDF tanpa login.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @if ($useManifest && $cssFile && $jsFile)
        <link rel="stylesheet" href="{{ $basePath }}/build/{{ $cssFile }}">
        <script type="module" src="{{ $basePath }}/build/{{ $jsFile }}"></script>
    @else
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
    @yield('content')
</body>
</html>
