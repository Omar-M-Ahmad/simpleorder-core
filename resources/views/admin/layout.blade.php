<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100">

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r">
            <div class="p-4 font-bold text-lg">
                Admin Panel
            </div>

            <nav class="p-4 space-y-2">
                <a href="{{ route('admin.categories.index') }}" class="block p-2 rounded hover:bg-gray-100">
                    Categories
                </a>
                <a href="{{ route('admin.products.index') }}" class="block p-2 rounded hover:bg-gray-100">
                    Products
                </a>
                <a href="{{ route('admin.orders.index') }}" class="block p-2 rounded hover:bg-gray-100">
                    Orders
                </a>
            </nav>
        </aside>

        <!-- Content -->
        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>

</body>

</html> 