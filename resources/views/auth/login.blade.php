@extends('layouts/main')
@section('container')

<div class="signup-container">
    @if(session()->has('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}.
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        </button>
      </div>
    @endif
    @if(session()->has('LoginFail'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('LoginFail') }}.
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        </button>
    </div>
    @endif
    <h2 class="form-title text-center">Log In</h2>
    <form action="/login" method="post">
        @csrf
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email" required value="{{ old('email') }}" autofocus>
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
        <button type="submit" class="btn btn-purple mt-3">Log In</button>
    </form>
    <p class="login-link">Don't have an account?  <a href="{{ url('user/signup') }}"><u>Sign Up</u></a></p>
</div>   
@endsection