@extends('layouts.public')

@section('content')
    <section class="py-24">
        <div class="grid max-w-6xl gap-16 px-6 mx-auto md:grid-cols-2">

            <div>
                @if($product->main_image)
                    <img src="{{ $product->main_image }}" class="w-full h-[520px] object-cover">
                @endif
            </div>

            <div>
                <h1 class="mb-4 text-3xl font-light">{{ $product->name }}</h1>
                <p class="mb-6 text-xl">{{ $product->price }} $</p>

                <p class="mb-8 text-gray-600">
                    {{ $product->short_description }}
                </p>

                <a href="#order"
                    class="inline-block px-8 py-3 text-sm transition border border-black hover:bg-black hover:text-white">
                    Order Now
                </a>
            </div>

        </div>
    </section>

    <section id="order" class="py-24 bg-gray-50">
        <div class="max-w-xl px-6 mx-auto">

            <h2 class="mb-6 text-xl font-light">Place your order</h2>

            <form method="POST" action="{{ route('orders.store') }}">
                @csrf

                <input name="customer_name" placeholder="Your name" class="w-full p-3 mb-4 border">

                <input name="customer_phone" placeholder="Phone number" class="w-full p-3 mb-4 border">

                <textarea name="customer_note" placeholder="Note (optional)" class="w-full p-3 mb-6 border"></textarea>

                <button class="w-full py-3 text-white bg-black">
                    Submit Order
                </button>

            </form>
        </div>
    </section>

@endsection