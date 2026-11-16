
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'PanenHub — Marketplace Hasil Pertanian')</title>

    <meta name="description"
        content="@yield('description', 'Temukan hasil pertanian segar langsung dari petani lokal melalui PanenHub.')">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col">

    @include('components.public.navbar')

    <main class="flex-1">
        @yield('content')
    </main>

    @include('components.public.footer')

</body>
</html>
