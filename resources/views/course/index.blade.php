@extends('user.instructor.index')
@section('content')
@if(session()->has('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}.
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        </button>
    </div>
    @endif
    
<div class="col-md-12">
    <h2><b>Course</b></h2>
    <form method="get" action="/instructor/searching-course">
    @csrf
    <div class="d-flex gap-3 mt-5">
        <div class="col-md-5 border border-dark">
            <input name="searchCourse" value="{{ old('searchCourse') }}" class="p-3 w-100" type="text" placeholder="Search for anything">
        </div>
        <div class="col-md-1">
            <button class="btn btn-dark p-3 " type="submit">
                <i data-feather="search"></i>
            </button>
        </div>
        <div class="col-md-3">
            <select name="searchOrderBy" class="p-3 border border-dark bg bg-white">
                <option value="ASC">Newest</option>
                <option value="DESC">Oldest</option>
            </select>
        </div>
    </form>
        <div class="col-md-2 ms-auto">
            <a href="{{ url('instructor/course/create') }}" class="btn btn-purple"><i data-feather="plus"></i>  New Course</a>
        </div>
    </div>
    @foreach ($user as $course)
        
        <div class="course-card border border-dark mt-4">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <img src="{{ asset($course->course_img) }}" alt="Course Icon" class="me-3 courseImg-preview">
                    <div>
                        <h5><a href="{{ url('course/'.$course->slug) }}" class="link"><b>{{$course->title}}</b></a></h5>
                    </div>
                </div>
                <a href="{{'/instructor/course/'.$course->slug.'/edit' }}" class="text-decoration-none text-primary p-5"><b>Edit / Manage Course</b></a>
            </div>
        </div>
    @endforeach

    </div>
</div> 
@endsection