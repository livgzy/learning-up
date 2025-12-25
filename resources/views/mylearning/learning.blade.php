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
  <style>
    
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3 sticky-top">
    <div class="container-fluid d-flex align-items-center">
        <a href="/mylearning" class="text-light me-3 text-decoration-none ">
            <i data-feather="arrow-left"></i> Back
        </a>
        <a class="navbar-brand fw-bold justify-content-cebter h-100 ms-auto" href="/">
            LearnHub
        </a>
        
    </div>
  </nav>

  <div class="container-fluid">
    <div class="row">
      <div class="col-md-3 sidebar-mylearning p-3">
        <h5 class="text-center">Course Content</h5>
        <div class="list-group">

          @foreach ($learnings->contents as $content)          
          <a href="javascript:void(0)" class="list-group-item list-group-item-action {{ $loop->first ? 'active' : '' }}" onclick="loadVideo('{{ asset('storage/'.$content->content) }}', this)"> {{ $content->content_title }}</a>
          @endforeach    
        </div>
      </div>

      <!-- Video Player -->
      <div class="col-md-9 p-0">
        <div class="video-player d-flex justify-content-center align-items-center">
          <video id="videoPlayer" class="w-100" controls autoplay>
            <source src=" {{ asset('storage/'.$firstContent->content) }} " type="video/mp4">
            Your browser does not support the video tag.
          </video>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function loadVideo(videoSrc, element) {
      const videoPlayer = document.getElementById('videoPlayer');
      videoPlayer.src = videoSrc;
      
      const links = document.querySelectorAll('.sidebar-mylearning .list-group-item');
      links.forEach(link => link.classList.remove('active'));
      element.classList.add('active');

      document.addEventListener('DOMContentLoaded', () => {
      const videoPlayer = document.getElementById('videoPlayer');

    });
    }
  </script>
  <script>
    feather.replace();
  </script>
</body>
</html>