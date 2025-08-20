@extends('frontend.layouts.master')

@section('content')
<section>
    <div class="container my-5">
        <div class="row">
            <div class="col-12 col-md-6 col-lg-4">
                <form class="FilterForm position-relative">
                    <label>
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                            <path fill="currentColor"
                                d="M10 18a7.952 7.952 0 0 0 4.897-1.688l4.396 4.396l1.414-1.414l-4.396-4.396A7.952 7.952 0 0 0 18 10c0-4.411-3.589-8-8-8s-8 3.589-8 8s3.589 8 8 8m0-14c3.309 0 6 2.691 6 6s-2.691 6-6 6s-6-2.691-6-6s2.691-6 6-6" />
                        </svg>
                    </label>
                    <input type="text" class="input-search" style="padding-right: 50px;" placeholder="ابحث...">
                </form>
            </div>
        </div>
        <div class="row mt-5 justify-content-center">
            @foreach ($categories as $category)
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <a href="{{ route('library.categories.courses', $category->slug) }}"
                        class="d-flex align-items-center justify-content-center flex-column libs-box">
                        <div class="svg1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="100" height="75" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M4 20q-.825 0-1.412-.587T2 18V6q0-.825.588-1.412T4 4h6l2 2h8q.825 0 1.413.588T22 8v10q0 .825-.587 1.413T20 20z" />
                            </svg>
                        </div>
                        <div class="svg2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="100" height="75" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M4 20q-.825 0-1.412-.587T2 18V6q0-.825.588-1.412T4 4h6l2 2h8q.825 0 1.413.588T22 8H4v10l2.4-8h17.1l-2.575 8.575q-.2.65-.737 1.038T19 20z" />
                            </svg>
                        </div>
                        <span class="pt-2 fw-bold text-dark">{{ $category->name }}</span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection