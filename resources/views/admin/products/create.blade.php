<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Product
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto bg-white p-6 rounded shadow">

            <h1 class="text-xl font-bold mb-4">Add Product</h1>

            @include('admin.products._form', [
                'route' => route('admin.products.store'),
                'method' => 'POST',
                'product' => null
            ])

        </div>
    </div>
</x-app-layout>