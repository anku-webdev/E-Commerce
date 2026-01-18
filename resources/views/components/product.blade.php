
@extends('layout')
        @push('styles')
            @vite(['resources/css/productCard.css'])
        @endpush
       
@section('content')
    <section class="product-container">
        <div class="left">
            <div class="left-main-image">
                  <img  class="image1" src="{{ asset($product['image']) }}"/> 
            </div>
            <div class="left-sub-images">
                {{-- <img class="image2" src="{{ asset($product['image-2']) }}" alt=""> --}}
                {{-- <img class="image3" src="{{ asset($product['image-3']) }}" alt=""> --}}
                {{-- <img class="image4" src="{{ asset($product['image-4']) }}" alt=""> --}}
            </div>
        </div>
        <div class="right">
            <div class="right-content">
                <h1 class="title">{{ $product['name'] }}</h1>
                <hr>
                <p class="rateing">⭐⭐⭐⭐⭐ {{ $product['rating'] }} | 128 reviews</p>

                <input type="hidden" id="product_id" value="{{ $product['id'] }}">
                <input type="hidden" id="product_title" value="{{ $product['title'] }}">
                <input type="hidden" id="product_name" value="{{ $product['name'] }}">
                <input type="hidden" id="product_price" value="{{ $product['price'] }}">
                <input type="hidden" id="product_image" value="{{ $product['image'] }}">
               <div class="price">
                    <div class="selling-price">
                        <span>PRICE</span>
                        <strong>₹{{ $product['price'] }}.00</strong>
                    </div>

                    <div class="mrp">
                        <span>M.R.P</span>
                        <del id="listPrice">₹3000.00</del>
                    </div>
                </div>
                 <div class="color-options">
                    <label class="color-box black">
                        <input type="radio" name="color" value="black">
                        <span></span>
                    </label>

                    <label class="color-box red">
                        <input type="radio" name="color" value="red">
                        <span></span>
                    </label>

                    <label class="color-box blue">
                        <input type="radio" name="color" value="blue">
                        <span></span>
                    </label>
                </div>
                <div class="size-options">
                    <label class="size-box">
                        <input type="radio" name="size" value="6">
                        <span>UK 6</span>
                    </label>

                    <label class="size-box">
                        <input type="radio" name="size" value="7">
                        <span>UK 7</span>
                    </label>

                    <label class="size-box">
                        <input type="radio" name="size" value="8">
                        <span>UK 8</span>
                    </label>

                    <label class="size-box">
                        <input type="radio" name="size" value="9">
                        <span>UK 9</span>
                    </label>
                </div>
               <div class="quantity">
                    <button type="button" class="qty-btn minus">−</button>
                    <input
                        type="number"
                        name="quantity"
                        id="quantity"
                        value="1"
                        min="1"
                        max="10"
                        readonly
                    >
                    <button type="button" class="qty-btn plus">+</button>
                </div>
                <div class="shoping-option">
                    <button type="button" class="buy-now">BUY NOW </button>
                    <button type="button" class="add-to-cart">ADD TO CART</button>

                </div>
                <div class="description">
                    <h3>{{ $product['name'] }} – Product Description</h3>
                       <p> Step into iconic style with the Nike Air Jordan, designed for athletes and streetwear lovers who demand performance and presence. Built with a premium upper for durability and breathability, this sneaker delivers all-day comfort without compromising on bold aesthetics.
                        The responsive Air cushioning absorbs impact and provides excellent energy return, making it perfect for both on-court action and everyday wear. A padded collar and secure lace-up closure ensure a snug fit, while the rubber outsole offers superior traction on multiple surfaces.
                        Whether you’re elevating your game or your street style, the Nike Air Jordan stands as a symbol of confidence, legacy, and innovation.</p>

                    <h3>Key Features</h3>
                        <p>
                            Premium synthetic & mesh upper for comfort and durability
                            Iconic Air cushioning for lightweight impact protection
                            Padded collar for ankle support
                            Durable rubber outsole with enhanced grip
                            Classic Air Jordan silhouette with modern detailing
                        </p>
                <h3>Ideal For</h3>
                <p>•Basketball • Casual Wear • Street Style • Daily Comfort</p>
                </div>
            </div>
        </div>
    </section>
@endsection
 @push('scripts')
          @vite(['resources/js/productCard.js'])
 @endpush