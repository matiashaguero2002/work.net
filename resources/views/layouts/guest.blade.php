<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'Work.net') — Work.net</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="{{ asset('assets/worknet-extra.css') }}" rel="stylesheet">

    <script>
        window.WN_ROUTES = {
            role: "{{ route('auth.role') }}",
        };
    </script>
</head>
<body>

    @include('partials.wn-background')

    @include('partials.wn-brand')

    @yield('content')

    <script>
        window.addEventListener('pageshow', function (e) {
            if (e.persisted) { location.reload(); }
        });
    </script>
</body>
</html>
