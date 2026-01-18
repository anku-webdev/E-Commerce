@extends('layout')
 @push('styles')
       @vite(['resources/css/mens.css'])
    @endpush
@section('content')
<section class="mens-section">
     <div class="mens-bg-container">
        <img src="{{asset('images/mens-bg-image.png')}}" >
     </div>
     <div class="hero-shoes-container">
        <div class="shoes-container">
           <div style="display: flex; flex-wrap: wrap; gap: 20px; padding:20px; margin-left:120px;">
     @foreach ($mensProducts as $product)
         <a href="/product/{{ $product['id'] }}" 
                style="text-decoration:none; color:inherit;">
                
                    <div style="
                        width: 250px;
                        border: 1px solid #ddd;
                        border-radius: 10px;
                        padding: 15px;
                        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
                        text-align: center;
                        cursor:pointer;
                    ">
                        <img 
                            src="{{ asset($product['image']) }}" 
                            alt="{{ $product['name'] }}"
                            style="width: 100%; height: 200px; object-fit: contain; margin-bottom:10px;"
                        >

                        <h3 style="font-size: 18px; margin-bottom: 10px;">
                    {{ $product['name'] }}
                </h3>

                <p style="font-size: 16px; font-weight: bold; color:#333; margin-bottom: 5px;">
                    ₹{{ $product['price'] }}
        </p>
        <p style="color: orange; margin-bottom: 10px;">
            ⭐ {{ $product['rating'] }}
        </p>
        <p style="font-size: 14px; color:#666;">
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
@push('scripts')
          @vite(['resources/js/app.js'])
          
@endpush