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
            @foreach ($course_files as $file)
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <a href="{{ asset('storage/files') . '/' .$file->file_name }}"
                        class="d-flex align-items-center justify-content-center flex-column libs-box">
                        <div class="svg1">   
                            <svg xmlns="http://www.w3.org/2000/svg" width="100" height="75" viewBox="0 0 24 24"><path fill="currentColor" d="M13 9V3.5L18.5 9M6 2c-1.11 0-2 .89-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6z"/></svg>
                        </div>
                        <div class="svg2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="100" height="75" viewBox="0 0 24 24"><path fill="currentColor" d="M13 9V3.5L18.5 9M6 2c-1.11 0-2 .89-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6z"/></svg>
                        </div>
                        <span class="pt-2 fw-bold text-dark">{{ $file->display_name }}</span>
                    </a>
                </div>
            @endforeach
            
        </div>
    </div>
</section>
     
@endsection


@section('js')

@endsection
