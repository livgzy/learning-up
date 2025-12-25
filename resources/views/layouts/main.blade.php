
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>LearnHub</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset("css/styles.css") }}">
    <!-- Trix  -->
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">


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
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-lg py-3">
        <div class="container-fluid">
            <h3>
            <a class="navbar-brand fw-bold justify-content-cebter h-100" href="/">
                LearnHub
            </a>
            </h3>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <!-- Navbar Content -->
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="categoriesDropdown" role="button">
                            Categories
                        </a>
                        <div class="dropdown-menu categories-container">         
                            <!-- Categories -->
                            <ul class="categories-main">
                                @foreach ($categories as $category)
                                <li class="dropdown-submenu">
                                    <a class="dropdown-item" href="{{ url('categories/' . $category->slug) }}">{{ $category->name }}</a>
                                        <div class="dropdown-menu subcategories-container">
                                            @foreach ($category->children as $child)
                                                <a class="dropdown-item" href="{{  url('categories/' . $category->slug. '/' .$child->slug ) }}">{{ $child->name }}</a>          
                                            @endforeach
                                        </div>
                                </li>                                
                                @endforeach
                            </ul>
                        </div>
                    </li>
                </ul>
                <!-- Search Bar -->
                <form class="d-flex mx-auto search-bar">
                    <input class="form-control me-2" type="search" placeholder="Search for anything" aria-label="Search">
                    <button class="btn btn-outline-secondary" type="submit">
                        <i data-feather="search"></i>
                    </button>
                </form>

                <!-- Right Side Menu -->
                <ul class="navbar-nav ms-auto mb-2">
                    
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i data-feather="shopping-cart"></i></a>
                    </li>
                    @auth
                        @can('instructor')
                        <li class="nav-item">
                            <a class="nav-link" href="{{url('instructor/course')}}">Instructor</a>
                        </li>
                        @else 
                        <li class="nav-item">
                            <a class="nav-link" href="#">Start Teaching</a>
                        </li>
                        @endcan                     
                    @endauth
                    
                    
                    @auth
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('mylearning') }}">My Learnings</a>
                    </li>
                    @endauth
                    @guest
                    <li class="nav-item">
                        <a class="nav-link" href="/login">Start Learning</a>
                    </li>
                    @endguest
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-cart"></i>
                        </a>
                    </li>
                    @guest
                    <li class="nav-item">
                        <a class="btn btn-outline-dark me-2" href="{{ url('/login') }}">Log In</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-dark text-white" href="{{ url('user/signup') }}">Sign Up</a>
                    </li> 
                    @endguest
                </ul>
                @auth
                <a class="nav-link dropdown-toggle d-flex align-items-center" href="" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="{{ asset(auth()->user()->foto_profile ) }}" alt="Profile Picture" class="nav-profile-img me-2">
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                    <li>
                        <a class="dropdown-item" href="/user/edit-profile"><b>{{ auth()->user()->name }}</b></a>
                        <p class="dropdown-item">{{ auth()->user()->email }}</p>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    @can('instructor')      
                    <li><a class="dropdown-item" href="{{ url('/instructor/course') }}">Instructor Dashboard</a></li>
                    <li><a class="dropdown-item" href="{{ url('/instructor/profile') }}">Profile</a></li>
                    @else
                    <li><a class="dropdown-item" href="{{ url('/user/edit-profile') }}">Profile</a></li>
                    @endcan
                    <li><a class="dropdown-item" href="{{ url('user/'.auth()->user()->slug) }}">Public Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{ url('mylearning') }}">My Learning</a></li>
                    <li><a class="dropdown-item" href="{{ url('dashboard/purchase-history') }}">Purchase history
                    </a></li>
                    <li><a class="dropdown-item" href="{{ url('mycart') }}">My Cart</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="/logout" method="post">
                        @csrf
                            <button type="submit" class="dropdown-item text-danger">Logout</button>
                        </form>
                    </li>
                </ul>
                @endauth
            </div>
        </div>
    </nav>
    @yield('container')

    @include('layouts.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
    <script>
        feather.replace();
    </script>
</body>
</html>
