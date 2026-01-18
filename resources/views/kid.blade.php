@extends('layout')

 @push('styles')
       @vite(['resources/css/mens.css'])
    @endpush
@section('content')
<section class="kids-section">

    <div class="kids-bg-container">
        <img src="{{ asset('images/kids-bg-image.png') }}" alt="Kids Background">
    </div>
{{ request()->path() }}

    <div class="hero-shoes-container">
        <div class="shoes-container">

            <div class="product-grid">
                @foreach ($kidsProducts as $product)
                    <a href="/product/{{ $product['id'] }}" class="product-link">

                        <div class="product-card">

                            <img 
                                src="{{ asset($product['image']) }}" 
                                alt="{{ $product['name'] }}"
                                class="product-image"
                            >

                            <h3 class="product-title">
                                {{ $product['name'] }}
                            </h3>

                            <p class="product-price">
                                ₹{{ $product['price'] }}
                            </p>

                            <p class="product-rating">
                                ⭐ {{ $product['rating'] }}
                            </p>

                            <p class="product-description">
                                {{ $product['description'] }}
                            </p>

                        </div>

                    </a>
                @endforeach
            </div>

        </div>
    </div>

</section>
@endsection
