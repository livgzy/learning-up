@extends('layouts/main') 
@section('container')
<div class="container-fluid">
    <div class="row justify-content-center">
        <!-- Sidebar -->
            <div class="nav flex-column col-md-3 col-lg-2 sidebar p-0 pt-4" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                <div class="mx-auto mb-3">
                    <img class="profile-img" src="{{ asset(auth()->user()->foto_profile ) }}" alt="">
                    <p class="text-center text-light mt-3 mb-0"><b>{{ auth()->user()->name }}</b></p>
                    <p class="text-center text-light mt-1"><i>{{ auth()->user()->headline}}</i></p>
                </div>
                <a href="{{ url('user/'.auth()->user()->slug) }}" class="nav-link">View Public Profile</a>
                <a href="{{ url('user/edit-profile') }}" class="nav-link {{ request()->is('user/edit-profile') ? 'active' : '' }}">Profile</a>
                <a href="{{ url('user/change-password') }}" class="nav-link {{ request()->is('user/change-password') ? 'active' : '' }}">Change Password</a>
                <a href="{{ url('dashboard/purchase-history') }}" class="nav-link {{ request()->is('dashboard/purchase-history') ? 'active' : '' }}">Purchase History</a>
                {{-- <a href="{{ url('user/detail-orderan') }}" class="nav-link {{ request()->is('user/detail-orderan') ? 'active' : '' }}">Detail Orderan</a> --}}
              </div>

        <div class="col-md-6 mt-4 mb-5">
            @yield('content')
        </div>
    </div>
</div>
@endsection