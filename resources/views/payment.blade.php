<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Checkout | Learnhub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset("css/styles.css") }}">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3 sticky-top">
        <div class="container-fluid d-flex align-items-center">
            <a class="navbar-brand fw-bold justify-content-cebter h-100" href="/">
                LearnHub
            </a>
            <a href="/course/{{ $course->slug }}" class="text-light me-3 text-decoration-none ms-auto">
                Cancel
            </a>
            
        </div>
    </nav>

    <div class="container my-5">
        <div class="row">
            <!-- Checkout Form -->
            <div class="col-md-6">
                <h3>Checkout</h3>

                <!-- Payment Method -->
                <div class="p-3">
                    <h5 class="mt-2 mb-3">Payment method</h5>
                    @error('method_id')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                    <form method="POST" action="/payment/checkout/{{ $course->slug }}">
                    @csrf
                        @foreach ($methods as $method)
                        <div class="border bg-light p-2">
                            <label class="form-check-label text-dark w-100" for="{{ $loop->iteration }}">
                            <input class="form-check-input" type="radio" name="method_id" value="{{ $method->id }}" id="{{ $loop->iteration }}">
                                <b>{{ $method->payment_method }}</b>
                            </label>
                        </div>
                        @endforeach
                            
                        <div class="border p-4">
                            <h5>Order details</h5>
                            <div class="d-flex gap-3">
                                <div style="width:80px;height:80px">
                                    <img src="{{ asset($course->course_img) }}" alt="Course Thumbnail" class="me-3 img-fluid">
                                </div>
                                <div>
                                    <p class="mb-1">{{ $course->title }}</p>
                                    <strong>Rp. {{ number_format($course->prices->price) }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary -->
            <div class="col-md-6">
                <div class="border border-dark rounded-2 p-4">
                    <h5 >Order summary</h5>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Original Price:</span>
                        <span>Rp. {{ number_format($course->prices->price) }}</span>
                    </div>
                    @if ($course->discount)
                    <div class="d-flex justify-content-between mb-3">
                        <span>Discount :</span>
                        <span>{{$course->discount * 100}}%</span>
                    </div>
                    @endif
                    
                    <div class="d-flex justify-content-between mb-4">
                        <strong>Total :</strong>
                        <strong>Rp. {{ number_format($course->prices->price*(1-$course->discount)) }}</strong>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">Complete Checkout</button>
                </form>
                    
                    <p class="text-center mt-3 text-muted">
                        <small>Happy Learning</small><br>
                    </p>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        feather.replace();
    </script>
</body>
</html>