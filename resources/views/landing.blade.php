@extends('layouts.public')

@section('content')

    {{-- HERO --}}
    <section class="py-32">
        <div class="max-w-5xl px-6 mx-auto text-center">

            <h1 class="mb-6 text-4xl font-light leading-tight md:text-5xl">
                A simple and elegant way<br>
                to receive product orders
            </h1>

            <p class="max-w-2xl mx-auto mb-10 text-gray-600">
                A minimal product ordering system designed for businesses
                that want a professional online presence without complex e-commerce setups.
            </p>

            <a href="{{ route('products.index') }}"
                class="inline-block px-10 py-3 text-sm transition border border-black hover:bg-black hover:text-white">
                View Demo
            </a>

        </div>
    </section>

    {{-- PROBLEM --}}
    <section class="py-24 bg-gray-50">
        <div class="max-w-4xl px-6 mx-auto text-center">

            <h2 class="mb-6 text-2xl font-light">The Problem</h2>

            <p class="leading-relaxed text-gray-600">
                Many small businesses rely on WhatsApp or Instagram to receive orders.
                This often leads to lost messages, unorganized requests,
                and an unprofessional customer experience.
            </p>

        </div>
    </section>

    {{-- SOLUTION --}}
    <section class="py-24">
        <div class="max-w-4xl px-6 mx-auto text-center">

            <h2 class="mb-6 text-2xl font-light">The Solution</h2>

            <p class="leading-relaxed text-gray-600">
                This system provides a clean product showcase and a simple ordering flow,
                allowing customers to place orders easily while giving business owners
                a clear dashboard to manage everything.
            </p>

        </div>
    </section>

    {{-- FEATURES --}}
    <section class="py-24 bg-gray-50">
        <div class="max-w-6xl px-6 mx-auto">

            <h2 class="mb-16 text-2xl font-light text-center">Key Features</h2>

            <div class="grid gap-12 text-center md:grid-cols-3">
                <div>
                    <h3 class="mb-2 font-medium">Luxury Product Display</h3>
                    <p class="text-sm text-gray-600">
                        Clean and elegant UI focused on the product itself.
                    </p>
                </div>

                <div>
                    <h3 class="mb-2 font-medium">Simple Order Flow</h3>
                    <p class="text-sm text-gray-600">
                        Customers submit orders without accounts or payments.
                    </p>
                </div>

                <div>
                    <h3 class="mb-2 font-medium">Admin Dashboard</h3>
                    <p class="text-sm text-gray-600">
                        Manage products and orders from a single place.
                    </p>
                </div>
            </div>

        </div>
    </section>

    {{-- USE CASES --}}
    <section class="py-24">
        <div class="max-w-5xl px-6 mx-auto text-center">

            <h2 class="mb-10 text-2xl font-light">Who is this for?</h2>

            <p class="leading-relaxed text-gray-600">
                This system is ideal for fashion brands, handmade products,
                local businesses, and anyone who wants a professional product
                ordering website without the complexity of a full e-commerce platform.
            </p>

        </div>
    </section>

    {{-- CTA --}}
    <section class="py-32 text-white bg-gray-900">
        <div class="max-w-4xl px-6 mx-auto text-center">

            <h2 class="mb-6 text-3xl font-light">
                Ready to use or customize
            </h2>

            <p class="mb-10 text-gray-300">
                Use it as a ready-made solution or customize it for your clients.
            </p>

            <a href="#contact"
                class="inline-block px-10 py-3 text-sm transition border border-white hover:bg-white hover:text-black">
                Contact Me
            </a>

        </div>
    </section>

@endsection