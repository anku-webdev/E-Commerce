@extends('layout')
     @push('styles')
       @vite(['resources/css/signUp.css'])
    @endpush
@section('content')
<div class="container">
    <div class="form_area">
        <p class="title">SIGN UP</p>
        <form action="{{ route('signUp.user') }}" method="POST">
            @csrf
            <div class="form_group">
                <label class="sub_title" for="name">Name</label>
                <input placeholder="Enter your full name" name='name' class="form_style" type="text">
                <span>
                    @error('name')
                    <div class="field-error">{{ $message }}</div>
                    @enderror
                </span>
            </div>
            <div class="form_group">
                <label class="sub_title" for="email">Email</label>
                <input placeholder="Enter your email" name='email' id="email" class="form_style" type="email">
                <span> 
                     @error('email')
                       <div class="field-error">{{ $message }}</div>
                     @enderror
                </span>
            </div>
            <div class="form_group">
                <label class="sub_title" for="password">Password</label>
                <input placeholder="Enter your password" name="password" id="password" class="form_style" type="password">
                  @error('password')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <button class="btn">SIGN UP</button>
                <p>Have an Account? <a class="link" href="login">Login Here!</a></p>
                <a class="link" href=""> </a>
            </div>
        </form>
        
    </div>
</div>    
@endsection
