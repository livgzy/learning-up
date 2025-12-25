@extends('user.instructor.index')
@section('content')
<div class="col-md-8">
@if(session()->has('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}.
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        </button>
    </div>
    @endif

    <h2><b>Edit Public Profile</b></h2>
    <form action="{{ url('user/'.auth()->user()->slug) }}" method="post" enctype="multipart/form-data">
        @method("PUT")
        @csrf
        <div class="mb-3">
            <label for="firstName" class="form-label">Name</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="firstName" placeholder="Enter your name" value="{{ auth()->user()->name }}" >
            @error('name')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="headline" class="form-label">Professional Headline</label>
            <input type="text" name="headline" class="form-control @error('headline') is-invalid @enderror" id="headline" placeholder="e.g., Instructor at Learnhub" value="{{ auth()->user()->headline }}" >
            @error('headline')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="bio" class="form-label">Biograpy</label>
            @error('bio')
            <p class="text-danger">
                {{ $message }}
            </p>
            @enderror
            <input id="bio" value="{{ auth()->user()->bio }}" type="hidden" name="bio">
            <trix-editor input="bio"></trix-editor>
            
        </div>
        <div class="mb-3">
            <label for="foto_profile" class="form-label @error('foto_profile') is-invalid @enderror">Photo Profile</label>
            <div class="col-md-8 border border-dark mb-3">
                <img src="{{ asset(auth()->user()->foto_profile ) }}" class="preview-img mx-auto d-block" alt="">
            </div>
            <input type="file" name="foto_profile" class="form-control" id="foto_profile">
            @error('foto_profile')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
    </form>
</div>
@endsection