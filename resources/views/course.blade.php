@extends('layouts/main') 
@section('container')

<div class="bg-primary text-light">
<div class="container py-5">
    <div class="row">
      <div class="col-md-8">
        <p class="fw-bold">
            <a href="{{  url('categories/'.$course->category->parent->slug) }}">
                {{ $course->category->parent->name }}
            </a> > 
            <a href="{{ url('categories/'. $course->category->parent->slug .'/'.$course->category->slug )}}">
                {{ $course->category->name }}
            </a> 
        </p>
        <h1 class="fw-bold">{{ $course->title }}</h1>
        <p class="lead">{{  $course->sub_title }}</p>
        <div class="d-flex align-items-center my-3 gap-2">
          @if ($course->discount)
            <h5 class="bg-warning p-2 rounded fw-bold text-dark mr-4">
              <span class="text-decoration-line-through">Rp. {{ number_format($course->prices->price) }}</span> 
            </h5>
            <h5 class="bg-warning p-2 rounded fw-bold text-dark mr-4">
              Rp. {{ number_format($course->prices->price * (1-$course->discount)) }}
            </h5>
            @else
            <h5 class="bg-warning p-2 rounded fw-bold text-dark">
            Rp. {{ number_format($course->prices->price) }}
            </h5>
            @endif
        </div>
        <p>
          <b>{{ $total->students->count() }} Students</b>
        </p>
        <p class="text-muted-light">Created by 
          <strong><a href="{{url('user/'.$course->user->slug)}}">{{ $course->user->name }}</a></strong>, {{ $course->user->headline }} 
        </p>
        <p class="text-muted-light">Last updated {{ $course->updated_at }} • <i data-feather='globe'></i> {{ $course->language}}, <b>{{ $course->level }}</b> Level </p>
      </div>
      <!-- Preview Section -->
      <div class="col-md-4 text-center">
        <div class="preview-card p-3 rounded bg-light shadow">
          <img src="{{ asset($course->course_img) }}" alt="Course Preview" class="img-fluid rounded mb-3">
            @auth
              @if ($isEnrolled)
              <a href="/mylearning/{{$course->slug}}" class="btn btn-purple w-100">Go to Course</a>  
              @else
              <a href="/payment/checkout/{{$course->slug}}" class="btn btn-purple w-100">Buy Now</a>               
              @endif
            @else
            <a href="/login" class="btn btn-purple w-100">Buy Now</a>
            @endauth
        </div>
      </div>
    </div>
  </div>
</div>

<div class="container my-5">
    <div class="row">
        <div class="col-md-6">
            <h3 class="mb-4 fw-bold">Course content</h3>
            <div class="accordion" id="accordionPanelsStayOpenExample">
                <div class="accordion-item">
                <h2 class="accordion-header" id="panelsStayOpen-headingOne">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="true" aria-controls="panelsStayOpen-collapseOne">
                    Contents
                    </button>
                </h2>
                <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse show" aria-labelledby="panelsStayOpen-headingOne">
                    <div class="accordion-body">
                        <table class="table">
                            @foreach ($course->contents as $content)
                            <tr>
                                <th scope="col"># {{$content->content_title}}</th>
                            </tr>   
                            @endforeach
                                                     
                          </table>
                    </div>
                </div>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <h3 class="mb-4 fw-bold">Requirement</h3>
            <ul>
                @foreach ($course->requirements as $requirement)
                <li class="fw-bold">{{ $requirement->requirement }}</li>
                @endforeach
            </ul>
        </div>
    </div> 
</div>

<div class="container mx-auto my-5">
  <div class="row">
    <div class=" col-md-9">
      <h2 class="fw-bold">Description</h2>
      <p class="mt-3">
        {!! $course->description !!}
      </p>    
    </div>
  </div>

  <div class="row justify-content-start mt-5">
    <div class="col-md-9">
      <h4 class="fw-bold">Instructor</h4>
      <a class="text-primary" href="{{ url('user/'.$course->user->slug) }}"><b><u>{{ $course->user->name }}</u></b></a>
      <span class="text-muted-light d-block fw-bold fs-7 mb-2">{{ $course->user->headline }}</span>
      <img src="{{asset($course->user->foto_profile)}}" style="width: 100px;height:100px;border-radius:100%" alt="">
      <p class="my-3">{!!$course->user->bio!!}</p>
    </div>
  </div>
</div>

<div class="container-fluid my-5">
  
</div>

@endsection