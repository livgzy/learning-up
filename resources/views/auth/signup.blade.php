@extends('layouts/main')
@section('container')
<div class="signup-container">
    <h2 class="form-title text-center">Sign up</h2>
    <form method="post" action="/user/signup">
        @csrf
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Full name" required value="{{ old('name') }}">
        @error('name')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
        @enderror

        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email" required value="{{ old('email') }}">
        @error('email')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
        @enderror

        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" required>
        @error('password')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
        @enderror
        
        <button type="submit" class="btn btn-purple mt-3">Sign up</button>
    </form>
    <p class="login-link">Already have an account? <a href="{{ url('/login') }}"><u>Log in</u></a></p>
</div>   
@endsection
