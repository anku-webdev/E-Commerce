@extends('layout')
    @push('styles')
       @vite(['resources/css/search-products.css'])
    @endpush
@section('content')

@if ($products->count() > 0)

<div class="search-result-container">
    <div class="shoes-container">
        <div class="product-grid">

            @foreach ($products as $product)
                <a href="/product/{{ $product->id }}" class="product-link">

                    <div class="product-card">
                        <img 
                            src="{{ $product->image }}" 
                            alt="{{ $product->name }}"
                            class="product-image"
                        >

                        <h3 class="product-title">
                            {{ $product->name }}
                        </h3>

                        <p class="product-price">
                            ₹{{ $product->price }}
                        </p>

                        <p class="product-rating">
                            ⭐ {{ $product->rating }}
                        </p>

                        <p class="product-desc">
                            {{ $product->description }}
                        </p>
                    </div>

                </a>
            @endforeach

        </div>
    </div>
</div>

@else
    <h2 class="no-product">No product found</h2>
@endif

@endsection
 @push('scripts')
          @vite(['resources/js/productCard.js'])
 @endpush