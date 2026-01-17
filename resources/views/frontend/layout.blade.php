<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name') }}</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-white text-gray-900">

    <header class="border-b">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-xl font-bold">
                Luxury Store
            </a>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="border-t mt-16">
        <div class="max-w-7xl mx-auto px-4 py-6 text-center text-sm text-gray-500">
            © {{ date('Y') }} Luxury Store
        </div>
    </footer>

</body>

</html>