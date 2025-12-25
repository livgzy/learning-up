@extends('layouts/main')
@section('container')
    <header class="hero-section text-center text-white bg-primary py-5">
        <div class="container">
            <h1 class="title">Learn New Skills, Anytime, Anywhere</h1>
            <p>Join thousands of learners from around the globe.</p>
            @guest
            <a href="/login" class="btn btn-light btn-lg btn-outline-dark mt-3">Get Started</a>
            @else
            <h2><a href="/mylearning"><b>Welcome Back, {{ auth()->user()->name }}</b></a></h2>
            @endguest
            
        </div>
    </header>
    {{-- @dd($courses) --}}
    <!-- Course Categories -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-4 "><b>Popular Categories</b></h2>
            <div class="row g-4">
                @foreach ($categories as $category)                 
                <div class="col-md-4">
                    <a href="{{ url('categories/' . $category->slug) }}">
                    <div class="card shadow-sm">
                        <img src="img/homeImg/1.png" style="width: 300px; height:200px" class="card-img-top" alt="Category">
                        <div class="card-body">
                            <h5 class="card-title">{{ $category->name }}</h5>
                            <p class="card-text">{{ $category->description }}</p>
                        </div>
                    </div>
                </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection