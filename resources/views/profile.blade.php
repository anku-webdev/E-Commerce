<div class="profile">
<img src="" alt="">

</div>

@extends('layout')
@push('styles')
            @vite(['resources/css/productCard.css'])
@endpush
        @section('content')
            <h4>PROFILE PAGE</h4>        
        @endsection


 @push('scripts')
          @vite(['resources/js/app.js'])
 @endpush