@extends('frontend.layouts.master')
@section('css')
    <style>
        :root {
            --primary: #3498db !important;
        }
    </style>
@endsection
@section('content')
<section>
    <div class="bgcolorsSec1 py-5">
        <div class="container">
            <div class="row text-center flex-lg-row-reverse g-4 justify-content-between align-items-center">
                <div class="col-12 col-lg-5">
                    <article class="fw-bold">
                        <h1 class="fs-2 fw-bolder text-primary" style="color: #fbc407 !important;">
                            علوم بلس
                        </h1>
                        <h3 class="fs-2 fw-bold my-3">
                            {{ $slider->first_text }}
                        </h3>
                        <p class="text-secondary">
                            {{ $slider->second_text }}
                        </p>
                        <a href="{{ route('courses.index') }}" class="btn btn-primary">
                        تعلم الان والدرس الاول مجاني
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:20px" class="">
                                <path fill-rule="evenodd"
                                    d="M11.03 3.97a.75.75 0 0 1 0 1.06l-6.22 6.22H21a.75.75 0 0 1 0 1.5H4.81l6.22 6.22a.75.75 0 1 1-1.06 1.06l-7.5-7.5a.75.75 0 0 1 0-1.06l7.5-7.5a.75.75 0 0 1 1.06 0Z"
                                    clip-rule="evenodd" />
                            </svg>
                        </a>
                    </article>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="h_iframe">
                        <!-- <img class="img-fluid" src="{{ asset('frontend/assets/images/Macbook-Flat.png') }}"> -->
                        <video poster="{{ asset('frontend/assets/images/logo_intro.png') }}" id="introVideo" controls autoplay muted >
                            <source src="{{ asset('frontend/assets/images/intro.mp4') }}" type="video/mp4">
                        </video>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="coursesSection mt-5">
    <div class="container">
        <div class="row justify-content-start">
            @foreach ($categories as $category)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="single-courses-category mb-3">
                        <a href="#" style="--primary: {{ $category->div_color }};">
                            {{-- <svg xmlns="http://www.w3.org/2000/svg" width="2em" height="2em" viewBox="0 0 24 24">
                                <path
                                    d="M20.26 7.8a4.82 4.82 0 0 0-3.93-2.44a3.91 3.91 0 0 0-2.54 1.09a10.58 10.58 0 0 0-1.52 1.71a11 11 0 0 0-1.63-1.72a4.39 4.39 0 0 0-2.88-1.08A5 5 0 0 0 3.7 8A11.49 11.49 0 0 0 2 14a7 7 0 0 0 .18 1.64A4.44 4.44 0 0 0 2.71 17a3.23 3.23 0 0 0 3 1.6c1.25 0 2.19-.56 3.3-2a26.4 26.4 0 0 0 2.21-3.6l.63-1.12c.06-.09.11-.18.16-.27l.15.25l1.79 3A14.77 14.77 0 0 0 16 17.63a3.38 3.38 0 0 0 2.55 1a3 3 0 0 0 2.54-1.23a2.2 2.2 0 0 0 .18-.28a4.1 4.1 0 0 0 .31-.63l.12-.35A6.53 6.53 0 0 0 22 15a9 9 0 0 0 0-1a11.15 11.15 0 0 0-1.74-6.2zm-10.12 3.56c-.64 1-1.57 2.51-2.37 3.61c-1 1.37-1.51 1.51-2.07 1.51a1.29 1.29 0 0 1-1.15-.66a3.3 3.3 0 0 1-.39-1.7A9.74 9.74 0 0 1 5.54 9a2.8 2.8 0 0 1 2.19-1.47A3 3 0 0 1 10 8.74a14.07 14.07 0 0 1 1 1.31zm8.42 5.12c-.48 0-.85-.19-1.38-.83A34.87 34.87 0 0 1 14.82 12l-.52-.86c-.36-.61-.71-1.16-1-1.65a2.46 2.46 0 0 1 .17-.27c.94-1.39 1.77-2.17 2.8-2.17a3.12 3.12 0 0 1 2.49 1.66a10.17 10.17 0 0 1 1.37 5.34c-.04 1.31-.34 2.43-1.57 2.43z"
                                    fill="currentColor" />
                            </svg> --}}
                            <img src="{{ $category->image }}" alt="" style="width:100px;">
                            <span class="mt-2">{{ $category->name }}</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="d-flex justify-content-center mt-5">
            <a class="btn btn-primary px-3 shadow-sm" href="{{ route('courses.index') }}">جميع الدورات </a>
        </div>
    </div>
</section>

@if($courses->count() > 0)
    <section class="newCoursesTech py-5 mb-5">
        <div class="container">
            <div class="row position-relative">
                <div class="swiper mySwipernewCoursesTech h-100" data-aos="zoom-in">
                    <div class="swiper-wrapper py-3">
                        @foreach ($courses as $course)
                            <div class="swiper-slide">
                                <div class="card border-0 shadow-sm">
                                    <a href="{{ route('courses.show', $course->slug) }}">
                                        <img class="card-img-top" height="300" src="{{ $course->image }}" alt="">
                                    </a>
                                    <div class="card-body position-relative">
                                        <a href="{{ route('courses.show', $course->slug) }}"
                                            class="courses-tag">{{ $course->category->name }}</a>
                                        <a href="{{ route('instructors.show', $course->instructor->username) }}" class="d-flex">
                                            <img src="{{ $course->instructor->image }}" class="rounded-circle border" width="30"
                                                height="30" alt="teacher" />
                                            <span class="px-2 text-dark">{{ $course->instructor->name }}</span>
                                        </a>
                                        <a href="{{ route('courses.show', $course->slug) }}"
                                            class="card-title fs-5 fw-bold mt-2">{{ $course->name }}</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @if ($courses->count() > 3)
                    <div class="navigation">
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-pagination"></div>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endif

@if($instructors->count() > 0)
    <section class="secInstructors py-5 mb-5">
        <div class="container">
            <div class="row justify-content-center position-relative" data-aos="zoom-in">
                <div class="col-12 text-center mb-4">
                    <h6 class="text-primary">تعرف علينا</h6>
                    <h3 class="">فريق من المعلمين</h3>
                </div>
                <div class="col-12 px-5">
                    <div class="swiper swiperInstructors h-100">
                        <div class="swiper-wrapper py-3">
                            @foreach ($instructors as $instructor)
                                <div class="swiper-slide">
                                    <div class="card background-transparent border-0">
                                        <img class="card-img-top" height="330" src="{{ $instructor->image }}" alt="">
                                        <div class="card-body text-center">
                                            <a href="{{ route('instructors.show', $instructor->username) }}"
                                                class="card-title fs-5 fw-bold">{{ $instructor->name }}</a>
                                            <p class="card-text text-primary">مدرس {{ $instructor->category->name }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="navigation">
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-center mt-3">
                    <a class="btn btn-primary px-3 shadow-sm" href="{{ route('instructors.index') }}">جميع المعلمين </a>
                </div>
            </div>
        </div>
    </section>
@endif

@if($reviews->count() > 0)
    <section class="secFAQ py-5 mb-5" id="saidAbout">
        <div class="container">
            <div class="row justify-content-center position-relative">
                <div class="col-12 text-center mb-4 pb-3">
                    <!-- <h6 class="text-primary">said about us</h6> -->
                    <h3 class="">ماذا قالو عنا</h3>
                </div>
                <div class="col-12 px-lg-5">
                    <div class="swiper-container swiperFAQ">
                        <div class="swiper-wrapper">
                            @foreach ($reviews as $review)
                                <div class="swiper-slide">
                                    <div class="text-center">
                                        <img src="{{ $review->image }}" alt="" class="img-fluid" height="365">
                                        {{-- <h4>‘‘{!! $review->comment !!}‘‘</h4>
                                        <span>{{ $review->customer_name }}</span>
                                        <p>{{ $review->customer_position }}</p>
                                        <p></p>--}}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

@if($guest_questions->count() > 0)
    <section class="secFAQ">
        <div class="container">
            <div class="row justify-content-center position-relative">
                <div class="col-12 text-center mb-4 pb-3">
                    <!-- <h6 class="text-primary">FAQ</h6> -->
                    <h3 class="">الأسئلة الأكثر تكرار</h3>
                </div>
                <div class="col-12 col-lg-10 px-lg-5">
                    <div class="accordion accordion-flush" id="accordionFlushExample">
                        @foreach($guest_questions as $key => $guest_question)
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button shadow-none border-0 @if($key !== 0) collapsed @endif " type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse{{ $key }}" aria-expanded="false"
                                        aria-controls="flush-collapse{{ $key }}">
                                        {{ $guest_question->question }}
                                    </button>
                                </h2>
                                <div id="flush-collapse{{ $key }}" class="accordion-collapse collapse @if($key == 0) show @endif"
                                    data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body">
                                        {!! $guest_question->answer !!}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    
<script>

window.addEventListener('load', function() {
    const video = document.getElementById('introVideo');
    video.muted = false; // إزالة كتم الصوت
    video.play().catch(error => {
      console.log("المتصفح منع تشغيل الفيديو تلقائيًا بالصوت:", error);
    });
  });
</script>

@endif

@endsection


@section('js')

@endsection
