@extends('frontend.layouts.master')

@section('content')
<section>
    <div class="container my-5">
        <div class="row align-items-center justify-content-around mb-5">
            <div class="col-12 col-lg-7">
                <h3>{{ $instructor->name }}</h3>
                <span class="sub-title">أستاذ {{ $instructor->category->name }}</span>
                <p>
                    {!! $instructor->description !!}
                </p>
            </div>
            <div class="col-12 col-lg-4">
                <img style="width:17rem;" class="img-fluid" src="{{ $instructor->image }}">
            </div>
        </div>
        <hr class="text-opacity-25">
        <div class="row position-relative mt-5 Courses">
            @foreach ($courses as $course)
            <div class="col-12 col-md-6 col-lg-4 mb-4 pb-3">
                <div class="card border-0 h-100">
                    <a href="{{ route('courses.show', $course->slug) }}">
                        <img class="card-img-top" height="300" src="{{ $course->image }}" alt="">
                    </a>
                    <div class="card-body text-center position-relative">
                        <a href="{{ route('courses.show', $course->slug) }}" class="courses-tag text-end">{{ $course->category->name }}</a>
                        <a href="{{ route('instructors.show', $course->instructor->username) }}" class="d-flex mb-3 align-items-center">
                            <img src="{{ $course->image }}"
                                class="rounded-circle border" width="30" height="30" alt="teacher" />
                            <span class="px-2 text-dark w-100 text-center">{{ $course->instructor->name }}</span>
                        </a>
                        <a href="{{ route('courses.show', $course->slug) }}" class="card-title fs-5 fw-bold">{{ $course->name }}</a>
                    </div> 
                    <div class="card-footer bg-white d-flex">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                viewBox="0 0 256 256">
                                <path fill="currentColor"
                                    d="M232 48h-72a40 40 0 0 0-32 16a40 40 0 0 0-32-16H24a8 8 0 0 0-8 8v144a8 8 0 0 0 8 8h72a24 24 0 0 1 24 24a8 8 0 0 0 16 0a24 24 0 0 1 24-24h72a8 8 0 0 0 8-8V56a8 8 0 0 0-8-8M96 192H32V64h64a24 24 0 0 1 24 24v112a39.8 39.8 0 0 0-24-8m128 0h-64a39.8 39.8 0 0 0-24 8V88a24 24 0 0 1 24-24h64Z" />
                            </svg>
                            1 دروس
                        </div>
                        <div class="ps-5 text-primary">
                            25
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
            
        </div>
    </div>
</section>
@endsection
