@extends('layouts/main') 
@section('container')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-3 text-center">

            <img src="{{ asset($user->foto_profile) }}" alt="Instructor Logo" class="profile-img">
            <div class="social-links mt-3">
                <a href="#"><i data-feather="facebook"></i></a>
                <a href="#"><i data-feather="instagram"></i></a>
                <a href="#"><i data-feather="linkedin"></i></a>
                <a href="#"><i data-feather="youtube"></i></a>
                <a href="#"><i data-feather="twitter"></i></a>
            </div>
        </div>
        <div class="col-md-9">
            <p class="text-muted mb-0">{{ strtoupper($user->roles) }}</p>
            <h1 class="fw-bold">{{ $user->name }}</h1>
            <p class="text-muted">{{ $user->headline }}</p>
            <div class="mb-3">
                <strong>Total students:</strong> {{$totalStudents}} &nbsp;&nbsp;|&nbsp;&nbsp;
            </div>
            <p>{!! $user->bio !!}</p>
        </div>
    </div>

    <hr class="my-5">

    <h2 class="fw-bold">My Courses ({{ $user->courses->count() }})</h2>
    <div class="row mt-4 mb-5">
        @foreach ($user->courses as $course)
        <div class="col-md-3 mb-5">
            <a href="{{ url('course/'.$course->slug) }}" target="_blank">
            <div class="card course-card ">
                <img src="{{ asset($course->course_img) }}" class="card-img-top">
                <div class="card-body">
                    <h5>{{$course->title}}</h5>
                    {{-- <p class="text-muted">4.8 ⭐ (3,235 ratings)</p> --}}
                    <p class="text-muted">43 total hours - 426 lectures - {{$course->level}}</p>
                    <span class="btn text-white bg-success">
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
@endsection