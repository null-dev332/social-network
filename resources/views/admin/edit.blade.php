<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · SocSit</title>
    <link rel="stylesheet" href="{{ asset('build/assets/app-BpvkRvRC.css') }}">
</head>
<body class="bg-neutral-50 text-neutral-900">
    <main class="mx-auto max-w-lg px-4 py-12">
        <a href="{{ $back }}" class="text-sm font-semibold">Back to list</a>
        <section class="card mt-4 p-6">
            <h1 class="mb-4 text-xl font-semibold">{{ $title }}</h1>
            @yield('form')
        </section>
    </main>
</body>
</html>
