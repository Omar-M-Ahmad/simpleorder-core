<form method="POST" action="{{ $route }}">
    @csrf
    @method($method)

    <div class="mt-4">
        <x-input-label for="name" value="Name" />

        <x-text-input id="name" type="text" name="name" value="{{ old('name', $category?->name) }}"
            class="block mt-1 w-full" placeholder="Category Name" required />

        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div class="mt-4">
        <x-input-label for="sort_order" value="Sort Order" />

        <x-text-input id="sort_order" type="number" name="sort_order"
            value="{{ old('sort_order', $category?->sort_order) }}" class="block mt-1 w-full"
            placeholder="Sort Order" />

        <x-input-error :messages="$errors->get('sort_order')" class="mt-2" />
    </div>

    @isset($category)
        <div class="block mt-4">
            <label for="is_active" class="inline-flex items-center">
                <input id="is_active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $category?->is_active)) class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                <span class="ms-2 text-sm text-gray-600">Active</span>
            </label>

            <x-input-error :messages="$errors->get('is_active')" />
        </div>
    @endisset

    <div class="mt-4 flex justify-end">
        <x-primary-button>
            {{ $category ? 'Update' : 'Save' }}
        </x-primary-button>
    </div>
</form>