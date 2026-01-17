<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="text-gray-900 bg-white">

    <header class="border-b">
        <div class="flex items-center justify-between px-6 py-4 mx-auto max-w-7xl">
            <a href="/" class="text-xl font-semibold tracking-wide">
                Luxury Store
            </a>

            <nav class="space-x-6 text-sm">
                <a href="{{ route('products.index') }}" class="hover:underline">Products</a>
                <a href="#contact" class="hover:underline">Contact</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="mt-24 border-t">
        <div class="px-6 py-8 mx-auto text-sm text-gray-500 max-w-7xl">
            © {{ now()->year }} Luxury Store
        </div>
    </footer>

</body>

</html>