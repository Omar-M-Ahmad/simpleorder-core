<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Categories List
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">

                    {{-- Page Header --}}
                    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h1 class="text-lg font-semibold text-gray-900">
                                Categories List
                            </h1>
                            <p class="mt-1 text-sm text-gray-600">
                                Manage categories and publishing status.
                            </p>
                        </div>

                        <div class="flex gap-2">
                            <a href="{{ route('admin.categories.create') }}">
                                <x-primary-button> + Add Category </x-primary-button>
                            </a>
                        </div>
                    </div>

                    {{-- Table --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr class="text-sm text-gray-600">
                                    <th class="px-4 py-3 text-left">Name</th>
                                    <th class="px-4 py-3 text-left">Status</th>
                                    <th class="px-4 py-3 text-center">Actions</th>
                                </tr>
                            </thead>

                            <tbody class="text-sm divide-y divide-gray-100">
                                @forelse($categories as $category)
                                    <tr class="transition hover:bg-gray-50">
                                        <td class="px-4 py-3 font-medium text-gray-900">
                                            {{ $category->name }}
                                        </td>

                                        <td class="px-4 py-3">
                                            @if ($category->is_active)
                                                <span class="badge badge-primary">Active</span>
                                            @else
                                                <span class="badge badge-warning">Hidden</span>
                                            @endif
                                        </td>
                                        
                                        <td class="px-4 py-3 text-right">
                                            <div class="flex items-center justify-end gap-3">
                                                {{-- Edit --}}
                                                <a href="{{ route('admin.categories.edit', $category) }}"
                                                    class="btn btn-primary">
                                                    Edit
                                                </a>

                                                {{-- Delete --}}
                                                <form method="POST"
                                                    action="{{ route('admin.categories.destroy', $category) }}"
                                                    onsubmit="return confirm('Are you sure Delete Category?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-danger">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                            No categories found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{-- Pagination --}}
                    <div class="mt-6">
                        {{ $categories->links() }}
                    </div>

                </div>
            </div>

        </div>
    </div>

</x-app-layout>