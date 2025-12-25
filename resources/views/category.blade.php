@extends('layouts/main') 
@section('container')
    <h3></h3>
    <p></p>
    <div class="container text-center py-5">
        <h1 class="fw-bold title">{{ $title }}</h1>
        <p class="lead">{{ $description }}</p>
    </div>
    {{-- @dd($courses) --}}
    <div class="container my-5s">
        <div class="row">
        @foreach($courses as $course)
        <div class="col-md-4 mb-4">
            <a href="{{ url('course/'. $course->slug) }}" target="_blank">
            <div class="card">
              <img src="{{ asset($course->course_img)}}" class="card-img-top" alt="Course 1">
              <div class="card-body">
                <h5 class="card-title">{{$course->title}}</h5>
                <p class="card-text">{{$course->sub_title}}</p>
                <p>Instructor By : {{ $course->user->name }}</p>
                <div class="d-flex justify-content-between">
                  <span class="btn bg-warning text-dark">
                    @if ($course->discount)
                        <span class="text-decoration-line-through">Rp. {{ number_format($course->prices->price) }}</span> 
                        Rp. {{ number_format($course->prices->price * (1-$course->discount)) }}
                    @else
                    Rp. {{ number_format($course->prices->price) }}
                    @endif
                  </span>
                </div>
                <div class="d-flex justify-content-between mt-2">
                  {{-- <span>373 lectures</span> --}}
                </div>
              </div>
            </div>
            </a>
        </div>
        @endforeach
        </div>
    </div>
@endsection