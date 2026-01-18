{{-- @php
    $grandTotal = 0;
@endphp


@if(count($cartData) > 0)
    @foreach ($cartData as $data )
       <div class="cart-items">
        <img src="{{ asset($data['image']) }}" alt="{{ $data['name'] }}"   width="80">
        <h3>{{$data['name']}}</h3>
        <p>{{$data['price']}}</p>
        <p>{{$data['quantity']}}</p>
        <p>{{$data['size']}}</p>
        <p>{{$data['price']*$data['quantity']}}</p>
       </div>

        @php
               $grandTotal += $data['price']  * $data['quantity'];
        @endphp
      
           
    @endforeach
@else
    <p>Your cart is empty 🛒</p>
@endif

 <div class="total">
           <h4>
                GrandTotal :
            </h4>
            <p>
                {{ $grandTotal }}
            </p>

        </div> --}}

@extends('layout')
        @push('styles')
            @vite(['resources/css/cart.css'])
        @endpush
@section('content')
        <div class="cart-container">
            <div id="cart-left">
                <h2>Shopping Cart</h2>
                    <hr>
                <div class="shopping-cart-item">
                    @if(count($cartData) > 0)
                        @foreach ($cartData as $data )
                            <div class="cart-item-left">
                                <img src="{{ asset($data['image']) }}" alt="{{ $data['name'] }}"   width="80">
                            </div>
                            <div class="cart-item-right">
                                <h3>{{ $data['name']  }}</h3>
                                <h3>{{ $data['color']  }}</h3>
                                <h3>{{ $data['size']  }}</h3>
                            </div>
                </div>
            </div>
            <div id="cart-right"></div>
               @endforeach
                    @else
                        <p>Your Cart is empty</p>
                    @endif
            </div>
     

@endsection