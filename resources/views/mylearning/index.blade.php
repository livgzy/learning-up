@extends('layouts/main') 
@section('container')
<div class="bg-dark text-white py-5 ">
    <div class="container title"><h1><b>My Learning</b></h1></div>
</div>

<div class="py-4 mt-4">
    <div class="container">
        <div class="row justify-content-start">
            @foreach ($courses->enrollment as $course)

            <div class="col-md-2 mb-5">
                <a href="{{ url('mylearning/'.$course->slug) }}">
                <div class="card border-0">
                    <img src="{{ asset($course->course_img)}}" class="card-img-top rounded" alt="Course">
                    <div class="card-body text-center">
                        <h6 class="card-title">{{ $course->title }}</h6>
                        <p class="card-text">{{ $course->user->name }}</p>
                    </div>                  
                </div>
            </a>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection