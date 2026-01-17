@extends('layouts.public')

@section('content')
    <section class="py-20">
        <div class="px-6 mx-auto max-w-7xl">

            <h1 class="mb-12 text-2xl font-light">Products</h1>

            <div class="grid grid-cols-1 gap-12 md:grid-cols-3">
                @foreach($products as $product)
                    <a href="{{ route('products.show', $product) }}" class="group">
                        <div class="mb-4 overflow-hidden bg-gray-100 aspect-square">
                            @if($product->main_image)
                                <img src="{{ $product->main_image }}"
                                    class="object-cover w-full h-full transition group-hover:scale-105">
                            @endif
                        </div>

                        <h2 class="text-sm font-medium">{{ $product->name }}</h2>
                        <p class="text-sm text-gray-500">{{ $product->price }} $</p>
                    </a>
                @endforeach
            </div>

        </div>
    </section>
@endsection