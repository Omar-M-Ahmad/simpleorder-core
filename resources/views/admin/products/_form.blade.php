<form method="POST" action="{{ $route }}" enctype="multipart/form-data">
    @csrf
    @method($method)

    {{-- Name Product --}}
    <div class="mt-4">
        <x-input-label for="name" value="Name" />

        <x-text-input id="name" type="text" name="name" value="{{ old('name', $product?->name) }}"
            class="block mt-1 w-full" placeholder="Product Name" required />

        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    {{-- Category --}}
    <div class="mt-4">
        <x-input-label for="category_id" value="Category" />

        <select id="category_id" name="category_id"
            class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"> {{ $category->name }} </option>
            @endforeach
        </select>

        <x-input-error :messages="$errors->get('price')" class="mt-2" />
    </div>

    {{-- Short Description --}}
    <div class="mt-4">
        <x-input-label for="short_description" value="Short Description" />

        <textarea id="short_description" name="short_description" rows="4" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
            placeholder="Lorem ipsum, dolor sit amet consectetur adipisicing elit...">{{ old('short_description', $product?->short_description) }}</textarea>

        <x-input-error :messages="$errors->get('short_description')" class="mt-2" />
    </div>

    {{-- Price --}}
    <div class="mt-4">
        <x-input-label for="price" value="Price" />

        <x-text-input id="price" type="number" name="price" min="1" value="{{ old('price', $product?->price) }}"
            class="block mt-1 w-full" placeholder="Price" />

        <x-input-error :messages="$errors->get('price')" class="mt-2" />
    </div>

    {{-- Is Active --}}
    @isset($product)
        <div class="block mt-4">
            <label for="is_active" class="inline-flex items-center">
                <input id="is_active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $product?->is_active)) class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                <span class="ms-2 text-sm text-gray-600">Active</span>
            </label>

            <x-input-error :messages="$errors->get('is_active')" />
        </div>
    @endisset

    {{-- Images --}}
    <div class="mt-4">
        <x-input-label for="images" value="Images" />

        <x-text-input id="images" type="file" name="images[]" class="block mt-1 w-full" multiple />

        <x-input-error :messages="$errors->get('images')" class="mt-2" />
    </div>

    <div class="mt-4 flex justify-end">
        <x-primary-button>
            {{ $product ? 'Update' : 'Save' }}
        </x-primary-button>
    </div>
</form>