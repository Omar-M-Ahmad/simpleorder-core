<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Show Order
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">

                    {{-- Page Header --}}
                    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h1 class="text-lg font-semibold text-gray-900">
                                Orders List
                            </h1>
                            <p class="mt-1 text-sm text-gray-600">
                                Manage orders and publishing status.
                            </p>
                        </div>
                    </div>

                    {{-- Table --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr class="text-sm text-gray-600">
                                    <th class="px-4 py-3 text-left">Customer</th>
                                    <th class="px-4 py-3 text-left">Phone</th>
                                    <th class="px-4 py-3 text-left">Status</th>
                                    <th class="px-4 py-3 text-left">Date</th>
                                    <th class="px-4 py-3 text-center">Action</th>
                                </tr>
                            </thead>

                            <tbody class="text-sm divide-y divide-gray-100">
                                @forelse($orders as $order)
                                    <tr class="transition cursor-pointer hover:bg-gray-50" onclick="window.location='{{ route('admin.orders.show', $order) }}'">
                                        <td class="px-4 py-3 font-medium text-gray-900">
                                            {{ $order->customer_name }}
                                        </td>
                                        <td class="px-4 py-3 font-medium text-gray-900">
                                            {{ $order->customer_phone }}
                                        </td>
                                        <td class="px-4 py-3 font-medium text-gray-900">
                                            <x-admin.status :status="$order->status" />
                                        </td>
                                        <td class="px-4 py-3 font-medium text-gray-900">
                                            {{ $order->created_at->format('Y-m-d') }}
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                            No orders found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-6">
                        {{ $orders->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>