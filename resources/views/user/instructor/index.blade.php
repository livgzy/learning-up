<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnHub</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset("css/styles.css") }}">
    <!-- Trix  -->
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
    <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        trix-toolbar [data-trix-button-group="file-tools"] {
            display: none;
        }
        trix-toolbar [data-trix-button-group="block-tools"] {
            display: none;
        }
    </style> 
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="nav flex-column col-md-3 col-lg-2 sidebar p-0 pt-4" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                <b>
                <a href="{{ url('instructor/course') }}" class="nav-link {{ request()->is('instructor/course') ? 'active' : '' }}">Course</a>
                <a href="{{ url('instructor/profile') }}" class="nav-link {{ request()->is('instructor/profile') ? 'active' : '' }}">Profile</a>
                <a href="{{ url('instructor/change-password') }}" class="nav-link {{ request()->is('instructor/change-password') ? 'active' : '' }}">Change Password</a>
                <a href="{{ url('instructor/perfomance') }}" class="nav-link {{ request()->is('instructor/perfomance') ? 'active' : '' }}">Performance</a>
                <a href="{{ url('instructor/enrollments') }}" class="nav-link {{ request()->is('instructor/enrollments') ? 'active' : '' }}">Enrollment</a>
                </b>
            </div>
    
            <!-- Main Content with Navbar -->
            <div class="col-lg-10">
                <nav class="navbar navbar-expand-lg navbar-light py-3">
                    <div class="container-fluid">
                        <div class="collapse navbar-collapse  justify-content-end" id="navbarNav">
                            <ul class="navbar-nav mr-4">
                                <li class="nav-item">
                                    <a class="nav-link" href="/">Student</a>
                                </li>       
                            </ul>
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{ asset(auth()->user()->foto_profile ) }}" alt="Profile Picture" class="nav-profile-img me-2">
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li>
                                    <a class="dropdown-item" href="{{ url('instructor/profile') }}"><b>{{ auth()->user()->name }}</b></a>
                                    <p class="dropdown-item">{{ auth()->user()->email }}</p>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ url('instructor/profile') }}">Profile</a></li>
                                <li><a class="dropdown-item" href="{{ url('user/'.auth()->user()->slug) }}">Public Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ url('mylearning') }}">My Learning</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="/logout" method="post">
                                    @csrf
                                        <button type="submit" class="dropdown-item text-danger">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
                <div class="row">
                <!-- Main Content -->
                    <div class="col-md-12 mt-2 mb-5 px-5">
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
    </div>
    


    @include('layouts.footer')
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        feather.replace();
    </script>
    
</body>
</html>

