@extends('frontend.layouts.master')

@section('content')
    <section class="Courses py-5 mb-5">
        <div class="container">
            <form class="FilterForm position-relative">
                <div class="row">
                    <div class="col-6 col-lg-4">
                        <label>
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M10 18a7.952 7.952 0 0 0 4.897-1.688l4.396 4.396l1.414-1.414l-4.396-4.396A7.952 7.952 0 0 0 18 10c0-4.411-3.589-8-8-8s-8 3.589-8 8s3.589 8 8 8m0-14c3.309 0 6 2.691 6 6s-2.691 6-6 6s-6-2.691-6-6s2.691-6 6-6" />
                            </svg>
                        </label>
                        <input type="text" class="input-search search" id="search_input" style="padding-right: 50px;" placeholder="ابحث...">
                    </div>
                    <div class="col-6 col-lg-2">
                        <label></label>
                        <select class="form-select select2C input-search bg-transparent shadow-none search"
                            aria-label="Default select example" id="search_sort">
                            <option value="none" selected="">فرز حسب</option>
                            <option value="name">ترتيب حسب الاسم </option>
                            <option value="price">ترتيب حسب السعر</option>
                        </select>
                    </div>
                </div>
            </form>


            <div class="row position-relative mt-5" id="course_list">
                @foreach ($courses as $course)
                    <div class="col-12 col-md-6 col-lg-4 mb-4 pb-3">
                        <div class="card border-0 h-100">
                            <a href="{{ route('courses.show', $course->slug) }}">
                                <img class="card-img-top" height="300" src="{{ $course->image }}" alt="">
                            </a>
                            <div class="card-body text-center position-relative">
                                <a href="{{ route('courses.show', $course->slug) }}"
                                    class="courses-tag text-end">{{ $course->category->name }}</a>
                                <a href="{{ route('instructors.show', $course->instructor->username) }}"
                                    class="d-flex mb-3 align-items-center">
                                    <img src="{{ $course->instructor->image }}" class="rounded-circle border" width="30"
                                        height="30" alt="teacher" />
                                    <span class="px-2 text-dark w-100 text-center">{{ $course->instructor->name }}</span>
                                </a>
                                <a href="{{ route('courses.show', $course->slug) }}" class="card-title fs-5 fw-bold">
                                    {{ $course->name }}
                                </a>
                            </div>
                            <div class="card-footer bg-white d-flex">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                        viewBox="0 0 256 256">
                                        <path fill="currentColor"
                                            d="M232 48h-72a40 40 0 0 0-32 16a40 40 0 0 0-32-16H24a8 8 0 0 0-8 8v144a8 8 0 0 0 8 8h72a24 24 0 0 1 24 24a8 8 0 0 0 16 0a24 24 0 0 1 24-24h72a8 8 0 0 0 8-8V56a8 8 0 0 0-8-8M96 192H32V64h64a24 24 0 0 1 24 24v112a39.8 39.8 0 0 0-24-8m128 0h-64a39.8 39.8 0 0 0-24 8V88a24 24 0 0 1 24-24h64Z" />
                                    </svg>
                                    {{ $course->lessons->count() }} دروس
                                </div>
                                <div class="ps-5 text-primary">
                                    {{ $course->lessons->count() }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="row">
                <nav aria-label="...">
                    <ul class="pagination justify-content-center">
                        <li class="page-item disabled">
                            <a class="page-link">Previous</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link shadow-none active" href="#">1</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link shadow-none" href="#">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </section>
@endsection

@section('js')
    {{-- <script src="{{ asset('admin_assets/js/axios.min.js') }}"></script> --}}

    {{-- <script>
        $('#search_input').on('change', function(e) {
            e.preventDefault();
            let $this = $(e.currentTarget);
            let q = $this.val(); 
            let sort = $('#search_sort').val();
            let url = "{{ route('courses.search', ['sort','q']) }}";
            let target_url = url.replace('sort', sort).replace('q', q);
            axios.get(`${target_url}`).then(response => {
                if (response.data.status == true) {
                    $("#course_list").empty().html(response.data.item.render);
                }
            });
        });
    </script>
    <script>
        $('#search_sort').on('change', function(e) {
            e.preventDefault();
            let $this = $(e.currentTarget);
            let sort = $this.val(); 
            let q = $('#search_input').val();
            let url = "{{ route('courses.search', ['sort','q']) }}";
            let target_url = url.replace('sort', sort).replace('q', q);
            axios.get(`${target_url}`).then(response => {
                if (response.data.status == true) {
                    $("#course_list").empty().html(response.data.item.render);
                }
            });
        });
    </script> --}}
@endsection
