<!DOCTYPE html>
<html lang="it" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="d-flex flex-column min-vh-100">

    <x-navbar />

    {{-- Success message --}}
    @if (session('success'))
        <div class="alert alert-success mt-5 mx-5">
            {{ session('success') }}
        </div>
    @endif

    <main class="container flex-grow-1">
        {{ $slot }}
    </main>

    <x-footer />

</body>

</html>