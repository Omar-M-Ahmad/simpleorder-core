@extends('layouts.public')

@section('content')
<section class="py-24">
<div class="grid items-center gap-16 px-6 mx-auto max-w-7xl md:grid-cols-2">

    <div>
        <h1 class="mb-6 text-4xl font-light leading-tight">
            Crafted products for<br>
            people who value quality
        </h1>

        <p class="mb-8 text-gray-600">
            Discover our curated selection of premium items,
            designed with simplicity and elegance.
        </p>

        <a href="{{ route('products.index') }}"
           class="inline-block px-8 py-3 text-sm transition border border-black hover:bg-black hover:text-white">
            View Products
        </a>
    </div>

    <div>
        <img src="{{ asset('images/hero.jpg') }}"
             class="w-full h-[420px] object-cover">
    </div>

</div>
</section>
@endsection
