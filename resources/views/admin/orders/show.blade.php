<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Order Details
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto space-y-6 sm:px-6 lg:px-8">
            {{-- Header --}}
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold">
                    Order #{{ $order->id }}
                </h1>

                <x-admin.status :status="$order->status" />
            </div>

            {{-- Customer Info --}}
            <div class="p-6 bg-white rounded shadow">
                <h2 class="mb-4 font-semibold">Customer Information</h2>

                <div class="grid grid-cols-1 gap-4 text-sm md:grid-cols-2">
                    <div>
                        <p class="text-gray-500">Name</p>
                        <p class="font-medium">{{ $order->customer_name }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Phone</p>
                        <p class="font-medium">{{ $order->customer_phone }}</p>
                    </div>

                    @if($order->customer_note)
                        <div class="md:col-span-2">
                            <p class="text-gray-500">Note</p>
                            <p class="font-medium">{{ $order->customer_note }}</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Order Items --}}
            <div class="p-6 bg-white rounded shadow">
                <h2 class="mb-4 font-semibold">Ordered Products</h2>

                <table class="w-full text-sm">
                    <thead class="text-gray-500 border-b">
                        <tr>
                            <th class="py-2 text-left">Product</th>
                            <th class="text-center">Qty</th>
                            <th class="text-right">Price</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($order->orderItems as $item)
                            <tr class="border-b">
                                <td class="py-3">
                                    {{ $item->product->name ?? 'Product deleted' }}
                                </td>
                                <td class="text-center">
                                    {{ $item->quantity }}
                                </td>
                                <td class="text-right">
                                    {{ $item->price_at_order }} $
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Total --}}
            <div class="flex items-center justify-between p-6 bg-white rounded shadow">
                <span class="text-lg font-semibold">Total</span>
                <span class="text-xl font-bold">{{ $order->total_price }} $</span>
            </div>

            {{-- Actions --}}
            @php
                $whatsappNumber = config('services.whatsapp.number');
                $message = urlencode($order->whatsappMessage());
                $url = "https://wa.me/{$whatsappNumber}?text={$message}";
            @endphp

            <div class="flex gap-3">
                <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 border rounded">
                    Back
                </a>

                <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="status" value="completed">

                    <button class="px-4 py-2 text-white bg-black rounded">
                        Mark as Completed
                    </button>
                </form>

                <a href="{{ $url }}" target="_blank" class="px-4 py-2 text-white bg-green-600 rounded">
                    <span class="inline-flex items-center gap-2">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2a10 10 0 00-8.94 14.47L2 22l5.68-1.49A10 10 0 1012 2z" />
                        </svg>
                        Send via WhatsApp
                    </span>

                </a>

            </div>
        </div>
    </div>
</x-app-layout>