@extends('layouts/main') 
@section('container')
<div class="bg-dark text-white text-center py-4">
    <h1>{{ $user->name }}</h1>
    <h3>{{ $user->headline }}</h3>
</div>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-2 text-white " >
            <img class="profile-img" src="{{ asset($user->foto_profile ) }}" alt="">
        </div>
        <div class="col-md-6 justify-content-start">
        {!! $user->bio !!}
        </div>
    </div>
</div>

<div class="bg-light py-4">
    <div class="container">
        <h2 class="text-center mb-4">Courses you're enrolled in</h2>
        <div class="row justify-content-center">
            @foreach ($user->enrollment as $course)

            <div class="col-md-3 mb-5">
                <a href="{{ url('course/'. $course->slug) }}">
                <div class="card border-0">
                    <img src="{{ asset($course->course_img)}}" class="card-img-top rounded" alt="Course">
                    <div class="card-body text-center">
                        <h6 class="card-title">{{ $course->title }}</h6>
                        <p class="card-text">{{ $course->user->name }}</p>
                        <span class="btn bg-success text-white">
                            @if ($course->discount)
                        <span class="text-decoration-line-through">Rp. {{ number_format($course->prices->price) }}</span> 
                        Rp. {{ number_format($course->prices->price * (1-$course->discount)) }}
                        @else
                        Rp. {{ number_format($course->prices->price) }}
                        @endif
                        </span>
                    </div>                  
                </div>
            </a>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection