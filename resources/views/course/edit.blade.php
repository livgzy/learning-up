<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Update Course | Learnhub</title>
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
    .lecture {
        margin: 10px 0;
        padding: 10px;
        border: 1px solid #000000;
        display: flex;
    }
    </style> 
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3 sticky-top">
        <div class="container-fluid d-flex align-items-center">
            <a href="/instructor/course" class="text-light me-3 text-decoration-none">
                <i data-feather="arrow-left"></i> Back to courses
            </a>
            
        </div>
    </nav>
    
    <div class="container">
        <div class="row col-md-11 mx-auto">
            <div class="border border-light shadow-lg px-5 py-3 my-5">
                <h1 class="text-start mb-4 title">Update Course Page</h1>
                <hr>
                <form action="/instructor/course/{{ $course->slug }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method("PUT")
                @if(session()->has('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    </button>
                </div>
                @endif
                    <div class="mb-3">
                        <label for="courseTitle" class="form-label">Course title</label>
                        <input name="title" type="text" class="form-control  @error('title') is-invalid @enderror" id="courseTitle" placeholder="Enter your course title" maxlength="80" value="{{ old('title', $course->title) }}">
                        <div>Your title should be a mix of attention-grabbing, informative, and optimized for search (max : 80)</div>
                        @error('title')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    
                    <div class="mb-3">
                        <label for="courseSubtitle" class="form-label">Course subtitle</label>
                        <input name="sub_title" type="text" class="form-control @error('sub_title') is-invalid @enderror" id="courseSubtitle" placeholder="Insert your course subtitle" maxlength="120" value="{{ old('sub_title', $course->sub_title) }}">
                        <div>Use 1 or 2 related keywords, and mention 3-4 of the most important areas that you've covered
                            during your course. (max : 120)</div>
                        @error('sub_title')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">                     
                        <label for="description" class="form-label">Course description</label>
                        @error('description')
                        <p class="text-danger">
                            {{ $message }}
                        </p>
                        @enderror
                        <input id="description" type="hidden" name="description" value="{{ old('description', $course->description) }}">
                        <trix-editor input="description"></trix-editor>
                        <div>Description should have a minimum of 200 words.                           
                        </div>                      
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label for="language" class="form-label">Language</label>
                            <select name="language" id="language" class="form-select @error('language') is-invalid @enderror">
                                <option value="0" disabled {{ old('language', $course->language) === null ? 'selected' : '' }}>-- Select Language --</option>
                                <option value="English" {{ old('language', $course->language) === 'English' ? 'selected' : '' }}>English (US)</option>
                                <option value="Indonesia" {{ old('language', $course->language) === 'Indonesia' ? 'selected' : '' }}>Indonesia</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label for="level" class="form-label">Level</label>
                            <select name="level" id="level" class="form-select @error('level') is-invalid @enderror">
                                <option value="0" disabled {{ old('level', $course->level) === null ? 'selected' : '' }}>-- Select Level --</option>
                                <option value="Beginner" {{ old('level', $course->level) === 'Beginner' ? 'selected' : '' }} >Beginner</option>
                                <option value="Intermediate" {{ old('language') === 'Intermediate' ? 'selected' : '' }}>Intermediate</option>
                                <option value="Advanced" {{ old('language', $course->level) === 'Advanced' ? 'selected' : '' }}>Advanced</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="subcategory" class="form-label">Subcategory</label>
                            <select name="category_id" id="subcategory" class="form-select @error('category_id') is-invalid @enderror">
                                <option disabled selected>-- Select Subcategory --</option>
                                @foreach ($subcategories as $subcategory)
                                    @if (old('category_id', $course->category_id) == $subcategory->id)
                                    <option selected value="{{ $subcategory->id }}">{{ $subcategory->name }} ({{$subcategory->parent->name}})</option>
                                    @else
                                    <option value="{{ $subcategory->id }}">{{ $subcategory->name }} ({{$subcategory->parent->name}})</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-4 col-md-3">
                        <label for="price" class="form-label">Price</label>
                            <select name="price_id" class="form-select @error('category_id') is-invalid @enderror">      
                                <option disabled selected>Select Price</option>
                                @foreach ($prices as $price)
                                @if (old('price_id', $course->price_id) == $price->id)                     
                                <option selected value="{{ $price->id }}">Rp. {{ number_format($price->price) }} ({{$price->tier}})</option>
                                @else                                 
                                <option value="{{ $price->id }}">Rp. {{ number_format($price->price) }} ({{$price->tier}})</option>
                                @endif
                                @endforeach
                            </select>
                    </div>

                    <div class="col-md-3">
                        <label for="discount" class="form-label">Discount</label>
                            <select name="discount" class="form-select">      
                                <option disabled selected>Select Discount</option>
                                <option value="">0</option>
                                <option value="0.19">19%</option>
                                <option value="0.39">39%</option>
                                <option value="0.59">59%</option>        
                                <option value="0.69">69%</option>        
                            </select>
                        </div>
                        <div class="mb-4">The Dicount Field not required to be filled in</div>
                    
                    <div class="mb-4 col-md-6">
                        <label for="requirement" class="form-label">Requirement</label>
                            @error('requirements')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                            @for ($i = 0; $i < 3; $i++)
                            <input 
                                type="text" 
                                name="requirements[]" 
                                class="form-control @error('requirements.' . $i) is-invalid @enderror" 
                                placeholder="Insert your course requirement"
                                value="{{ old('requirements.' . $i, $course->requirements[$i]->requirement) }}"
                                maxlenght="50"
                            >      
                                @error("requirements.$i")
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror                
                            @endfor 
                                                      
                    </div>

                    <div class="mb-4 col-md-6">
                        <label for="course_img" class="form-label">Course Image</label>
                        <div class="col-sm-6 border border-dark mb-3">
                            <img src="{{ asset( $course->course_img ) }}" class=" mx-auto d-block img-fluid" alt="">
                        </div>
                        <input type="file" name="course_img" class="form-control" id="course_img">
                        @error('course_img')
                        <p class="text-danger">
                            {{ $message }}
                        </p>
                        @enderror
                        
                    </div>

                    <div class="mb-4 col-md-8">
                        <label for="content" class="form-label">Course Content</label>
                        <p class="text-muted">Update More Content to Your Course</p>
                        <div id="curriculum-container">
                            @foreach ($course->contents as $index => $content)
                                <div class="lecture">
                                    <div>
                                        <span class="lecture-number">Lecture {{ $loop->iteration }}: </span>
                                        <input 
                                            value="{{ old('contents.' . $index . '.content_title', $content->content_title) }}" 
                                            maxlength="50" 
                                            type="text" 
                                            placeholder="Enter title" 
                                            disabled
                                        />
                                    </div>
                                    <div class="ms-auto">                                
                                        <input 
                                            type="file" class="file-input form-control m-0" disabled 
                                        />
                                    </div>
                                </div>
                            @endforeach
                            @error('contents.*')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                            
                        </div>
                        <div class="col-md-3 mb-5">
                            <button id="add-lecture" class="btn btn-purple" type="button">+ Content Item</button>
                        </div>    
                    </div>

                    <button type="submit" class="btn btn-dark mb-5">Submit Course</button>
                </form>
            </div>
            {{-- @dd($errors) --}}
        </div>
    </div>
    @include('layouts.footer')
    <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        feather.replace();
    </script>
        <script>
            let lectureCount = 1;

            document.getElementById('add-lecture').addEventListener('click', addLecture);

            function addLecture() {
                lectureCount++;
                const container = document.getElementById('curriculum-container');

                const lectureDiv = document.createElement('div');
                lectureDiv.classList.add('lecture');
                lectureDiv.innerHTML = `
                <div>
                    <span class="lecture-number">Lecture 1: </span>
                    <input name="contents[][content_title]"  maxlenght="50" type="text" placeholder="Enter title" />
                    <button class="edit-title bg-white" type="button"><i data-feather="edit-2"></i></button>
                    <button class="delete-lecture bg-white" type="button"><i data-feather="trash"></i></button>
                </div>
                <div class="ms-auto">
                    <input name="contents[][content]" type="file" class="file-input form-control m-0" />
                </div>
                `;

                addEventListeners(lectureDiv);
                container.appendChild(lectureDiv);

                updateLectureNumbers();
                feather.replace();
            }

            function addEventListeners(lectureDiv) {
                lectureDiv.querySelector('.edit-title').addEventListener('click', () => {
                    lectureDiv.querySelector('.lecture-title').focus();
                });

                lectureDiv.querySelector('.delete-lecture').addEventListener('click', () => {
                    lectureDiv.remove();
                    lectureCount--;
                    updateLectureNumbers();
                });

            }

            function updateLectureNumbers() {
                const lectures = document.querySelectorAll('.lecture');
                lectures.forEach((lecture, index) => {
                    const lectureNumber = lecture.querySelector('.lecture-number');
                    lectureNumber.textContent = `Lecture ${index + 1}: `;
                });
            }

            const firstLecture = document.querySelector('.lecture');
            addEventListeners(firstLecture);
        </script>
    
</body>
</html>