@extends('user.instructor.index')
@section('content')
<div class="col-md-8">
@if(session()->has('fail'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('fail') }}.
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        </button>
    </div>
    @elseif (session()->has('success_pass'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success_pass') }}.
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        </button>
    </div>
    @endif                 
    <h2><b>Change Password</b></h2>
    <form action="{{ url('user/change-password/') }}" method="post" >
        @csrf
        <div class="mb-3">
            <label for="oldpass" class="form-label">Old Password</label>
            <input type="password" name="old_password" class="form-control @error('old_password') is-invalid @enderror" id="oldpass" placeholder="Enter your old password" >
            @error('old_password')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="newpass" class="form-label">New Password</label>
            <input type="password" name="new_password" class="form-control @error('new_password') is-invalid @enderror" id="newpass" placeholder="Enter your new password"  >
            @error('new_password')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="confirm" class="form-label">Re-Type New Password</label>
            <input type="password" name="new_password_confirmation" class="form-control" id="confirm" placeholder="Re-type New Password"  >           
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
    </form>
</div>
@endsection