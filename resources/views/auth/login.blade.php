@extends('layout')
@push('styles')
       @vite(['resources/css/login.css'])
@endpush
@section('content')
<div class="form-container">
	<p class="title">Login</p>
	<form class="form" action="{{ route('login.post') }}" method="POST">
    @csrf

    <div class="input-group">
        <label>Email</label>
        <input type="email" name="email" required>
          @error('email')
                <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="input-group">
        <label>Password</label>
        <input type="text" name="password" required>
        
    </div>
    <div class="sign-up">Don't Have account ?<a href="/signUp">SignUp</a></div>
    <button class="sign">Sign in</button>
</form>

</div>
@endsection
<!-- From Uiverse.io by mi-series --> 
{{-- <div class="container">
    <div class="form_area">
        <p class="title">SIGN UP</p>
	<form class="form" action="{{ route('login.post') }}" method="POST">
            <div class="form_group">
                <label class="sub_title" for="email">Email</label>
                <input placeholder="Enter your email" id="email" class="form_style" type="email" name="email">
                @error('email')
                 <div class="field-error">{{ $message }}</div>
                @enderror
            </div>
            <div class="form_group">
                <label class="sub_title" for="password">Password</label>
                <input placeholder="Enter your password" id="password" class="form_style" type="password" name="password">
                 @error('password')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <button class="btn">SIGN IN</button>
                <p>Don't Have an Account? <a class="link" href="">Sign in Here!</a></p><a class="link" href="">
            </a></div><a class="link" href="">
        
    </a></form></div><a class="link" href="">
</a></div> --}}