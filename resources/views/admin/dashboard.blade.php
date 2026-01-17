<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Stats --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                <x-admin.stat title="Products" :value="$productsCount" />
                <x-admin.stat title="Orders" :value="$ordersCount" />
                <x-admin.stat title="New Orders" :value="$newOrdersCount" />
            </div>

            {{-- Latest Orders --}}
            <div class="bg-white rounded shadow p-6">
                <h2 class="font-semibold mb-4">Latest Orders</h2>

                @if($latestOrders->count())
                    <table class="w-full text-sm">
                        <thead class="border-b">
                            <tr class="text-left text-gray-500">
                                <th>#</th>
                                <th>Customer</th>
                                <th>Status</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($latestOrders as $order)
                                <tr class="border-b">
                                    <td>{{ $order->id }}</td>
                                    <td>{{ $order->customer_name }}</td>
                                    <td>
                                        <x-admin.status :status="$order->status" />
                                    </td>
                                    <td>{{ $order->total_price }}$</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-gray-500">No orders yet.</p>
                @endif
            </div>

        </div>
    </div>
    
</x-app-layout>