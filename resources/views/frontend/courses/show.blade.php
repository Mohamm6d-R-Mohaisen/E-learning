@extends('frontend.layouts.master')
@section('css')
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/toastr.min.css') }}" />
@endsection
@section('content')
    <section class="my-3 py-4">
        <div class="container">
            <div class="row">
                <div class="col-12 col-lg-8">
                    <h2 class="fw-bold">{{ $course->name }}</h2>
                    <p class="opacity-75 text-dark mb-0">{{ $course->name }}</p>
                    {{-- <div class="d-flex justify-content-center align-items-center mb-4">
                        <div class="d-flex align-items-center border-lAr">
                            <svg class="opacity-50 text-dark mx-1" xmlns="http://www.w3.org/2000/svg" width="1em"
                                height="1em" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M4 20q-.825 0-1.412-.587T2 18V6q0-.825.588-1.412T4 4h6l2 2h8q.825 0 1.413.588T22 8H11.175l-2-2H4v12l2.4-8h17.1l-2.575 8.575q-.2.65-.737 1.038T19 20zm2.1-2H19l1.8-6H7.9zm0 0l1.8-6zM4 8V6z" />
                            </svg>
                            <div class="d-flex flex-column px-2">
                                <span class="text-primary">المجموعة</span>
                                <span>{{ $course->category->name }}</span>
                            </div>
                        </div>
                        <div class="ps-3">
                            <a href="#" class="opacity-50 text-dark mx-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                                    <path fill="currentColor"
                                        d="m20.665 3.717l-17.73 6.837c-1.21.486-1.203 1.161-.222 1.462l4.552 1.42l10.532-6.645c.498-.303.953-.14.579.192l-8.533 7.701h-.002l.002.001l-.314 4.692c.46 0 .663-.211.921-.46l2.211-2.15l4.599 3.397c.848.467 1.457.227 1.668-.785l3.019-14.228c.309-1.239-.473-1.8-1.282-1.434" />
                                </svg>
                            </a>
                            <a href="" class="opacity-50 text-dark mx-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                                    <path fill="currentColor"
                                        d="M19.05 4.91A9.816 9.816 0 0 0 12.04 2c-5.46 0-9.91 4.45-9.91 9.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21c5.46 0 9.91-4.45 9.91-9.91c0-2.65-1.03-5.14-2.9-7.01m-7.01 15.24c-1.48 0-2.93-.4-4.2-1.15l-.3-.18l-3.12.82l.83-3.04l-.2-.31a8.264 8.264 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24c2.2 0 4.27.86 5.82 2.42a8.183 8.183 0 0 1 2.41 5.83c.02 4.54-3.68 8.23-8.22 8.23m4.52-6.16c-.25-.12-1.47-.72-1.69-.81c-.23-.08-.39-.12-.56.12c-.17.25-.64.81-.78.97c-.14.17-.29.19-.54.06c-.25-.12-1.05-.39-1.99-1.23c-.74-.66-1.23-1.47-1.38-1.72c-.14-.25-.02-.38.11-.51c.11-.11.25-.29.37-.43s.17-.25.25-.41c.08-.17.04-.31-.02-.43s-.56-1.34-.76-1.84c-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.43.06-.66.31c-.22.25-.86.85-.86 2.07c0 1.22.89 2.4 1.01 2.56c.12.17 1.75 2.67 4.23 3.74c.59.26 1.05.41 1.41.52c.59.19 1.13.16 1.56.1c.48-.07 1.47-.6 1.67-1.18c.21-.58.21-1.07.14-1.18s-.22-.16-.47-.28">
                                    </path>
                                </svg>
                            </a>
                        </div>
                    </div> --}}
                </div>
                <div class="col-12 col-lg-4">
                    <h3 class="fw-bold pt-4"> 
                        @if (auth()->guard('student')->check() && $student->order($course->id) !== null)
                            ريال {{ $student->order($course->id)->total }}
                        @endif 
                    </h3>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-lg-8">
                    <div class="position-relative img-courses mb-3">
                        <a href="#" class="introduction_video" data-bs-toggle="modal"
                            data-bs-target="#introduction_video">
                            @if (isset($course->video))
                                <video src="{{ $course->video }}"></video>
                                <button class="btn position-absolute top-50 start-50 translate-middle">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="7em" height="7em"
                                        viewBox="0 0 16 16">
                                        <path fill="var(--primary)"
                                            d="M8 1c3.9 0 7 3.1 7 7s-3.1 7-7 7s-7-3.1-7-7s3.1-7 7-7m0-1C3.6 0 0 3.6 0 8s3.6 8 8 8s8-3.6 8-8s-3.6-8-8-8" />
                                        <path fill="var(--primary)" d="M6 4v8l6-4z" />
                                    </svg>
                                </button>
                            @else
                                <img src="{{ $course->image }}" alt="image" class="img-fluid w-100">
                            @endif
                        </a>
                    </div>
                    <div class="mb-4">
                        <h4 class="fw-bold">الوصف</h4>
                        <p class="opacity-75 text-dark">{!! $course->description !!}</p>
                    </div>

                    <div class="mb-4">
                        <h4 class="mb-3 fw-bold">فيديوهات الدورة</h4>
                        <div>
                            {{-- <p class="d-inline-flex gap-1 m-0 w-100">
                                <a class="btn btn-primary rounded-0 w-100 text-start fs-5 fw-bold px-4 border"
                                    data-bs-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false"
                                    aria-controls="collapseExample">
                                    الفصل  {{ $key }}
                                </a>
                            </p> --}}
                            <div class=" ">
                                <table class="table border mb-0">
                                    <tbody>
                                        @foreach ($lessons as $key => $lesson)
                                            <tr>
                                                <td>الدرس {{ $key + 1 }}</td>
                                                <td>
                                                    <a href="#" class="lesson"
                                                        data-url="{{ route('courses.lesson_video', $lesson->id) }}"
                                                        data-id="{{ $lesson->id }}">{{ $lesson->name }}</a>
                                                </td>
                                                <td >
                                                    @if (auth()->guard('student')->check() || auth()->guard()->check())
                                                        @if ($lesson->is_free == 1)
                                                            <i class="fas fa-check-circle text-success me-2"></i>
                                                        @elseif(
                                                            $student->order($course->id) &&
                                                                ($student->order($course->id)->status == 'paided' || $student->order($course->id)->status == 'partial_paided'))
                                                        @else
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                height="16" fill="#928e8e" class="bi bi-lock-fill"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2m3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2" />
                                                            </svg>
                                                        @endif
                                                    @else
                                                        @if ($lesson->is_free == 1)
                                                            <i class="fas fa-check-circle text-success me-2"></i>
                                                        @else
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                height="16" fill="#928e8e" class="bi bi-lock-fill"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2m3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2" />
                                                            </svg>
                                                        @endif
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


                </div> 
                <div class="col-12 col-lg-4">
                    @if (auth()->guard('student')->check() || auth()->guard()->check())
                        @if ($student->order($course->id) !== null && $student->order($course->id)->status == 'partial_paided')
                            <a href="{{ route('checkout.index', ['course' => $course->slug, 'subscription_id' => $student->order($course->id)->courseSubscription->subscription_id]) }}"
                                class="btn btn-primary">
                                إكمال الدفع
                                <svg xmlns="http://www.w3.org/2000/svg" class="ms-2 my-1" width="24" height="24"
                                    viewBox="0 0 24 24">
                                    <path fill="currentColor"
                                        d="M20.56 3.34a1 1 0 0 0-1-.08l-17 8a1 1 0 0 0-.57.92a1 1 0 0 0 .6.9L8 15.45v6.72L13.84 18l4.76 2.08a.93.93 0 0 0 .4.09a1 1 0 0 0 .52-.15a1 1 0 0 0 .48-.79l1-15a1 1 0 0 0-.44-.89M18.1 17.68l-5.27-2.31L16 9.17l-7.65 4.25l-2.93-1.29l13.47-6.34Z" />
                                </svg>
                            </a>
                        @elseif($student->order($course->id) !== null && $student->order($course->id)->status == 'paided')
                            <a href="#" class="btn btn-success px-4 py-2 shadow-sm rounded-0 fw-bold fw-4">
                                تم الشراء
                            </a>
                        @else
                            {{-- <a href="{{ route('checkout.index', $course->slug) }}" class="btn btn-primary px-4 py-2 shadow-sm rounded-0 fw-bold fw-4">
                                اشترِ الآن
                                <svg xmlns="http://www.w3.org/2000/svg" class="ms-2 my-1" width="24" height="24"
                                    viewBox="0 0 24 24">
                                    <path fill="currentColor"
                                        d="M20.56 3.34a1 1 0 0 0-1-.08l-17 8a1 1 0 0 0-.57.92a1 1 0 0 0 .6.9L8 15.45v6.72L13.84 18l4.76 2.08a.93.93 0 0 0 .4.09a1 1 0 0 0 .52-.15a1 1 0 0 0 .48-.79l1-15a1 1 0 0 0-.44-.89M18.1 17.68l-5.27-2.31L16 9.17l-7.65 4.25l-2.93-1.29l13.47-6.34Z" />
                                </svg>
                            </a> --}}

                            <a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal"
                                class="btn btn-primary">
                                اشترِ الآن
                                <svg xmlns="http://www.w3.org/2000/svg" class="ms-2 my-1" width="24" height="24"
                                    viewBox="0 0 24 24">
                                    <path fill="currentColor"
                                        d="M20.56 3.34a1 1 0 0 0-1-.08l-17 8a1 1 0 0 0-.57.92a1 1 0 0 0 .6.9L8 15.45v6.72L13.84 18l4.76 2.08a.93.93 0 0 0 .4.09a1 1 0 0 0 .52-.15a1 1 0 0 0 .48-.79l1-15a1 1 0 0 0-.44-.89M18.1 17.68l-5.27-2.31L16 9.17l-7.65 4.25l-2.93-1.29l13.47-6.34Z" />
                                </svg>
                            </a>
                        @endif
                    @else
                        <a class="btn btn-primary"
                            data-bs-toggle="modal" data-bs-target="#exampleModal">الخطط والأسعار
                            <svg xmlns="http://www.w3.org/2000/svg" class="ms-2 my-1" width="24" height="24"
                                viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M20.56 3.34a1 1 0 0 0-1-.08l-17 8a1 1 0 0 0-.57.92a1 1 0 0 0 .6.9L8 15.45v6.72L13.84 18l4.76 2.08a.93.93 0 0 0 .4.09a1 1 0 0 0 .52-.15a1 1 0 0 0 .48-.79l1-15a1 1 0 0 0-.44-.89M18.1 17.68l-5.27-2.31L16 9.17l-7.65 4.25l-2.93-1.29l13.47-6.34Z" />
                            </svg>
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-primary">سجل دخول
                            <svg xmlns="http://www.w3.org/2000/svg" class="ms-2 my-1" width="24" height="24"
                                viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M20.56 3.34a1 1 0 0 0-1-.08l-17 8a1 1 0 0 0-.57.92a1 1 0 0 0 .6.9L8 15.45v6.72L13.84 18l4.76 2.08a.93.93 0 0 0 .4.09a1 1 0 0 0 .52-.15a1 1 0 0 0 .48-.79l1-15a1 1 0 0 0-.44-.89M18.1 17.68l-5.27-2.31L16 9.17l-7.65 4.25l-2.93-1.29l13.47-6.34Z" />
                            </svg>
                        </a>
                        <p>"احصل على خصومات حصرية مع الخطط الذهبية والماسية والفضية! سجل دخولك الآن."</p>
                    @endif

                    <div class="cDetalBox mt-3">
                        <ul class="cDetalBox-list p-0 m-0" style="direction: ltr;">
                            <li>
                                <span>{{ $course->lessons->groupBy('chapter')->count() }}</span>
                                <span>
                                    وحدات
                                    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                        viewBox="0 0 24 24">
                                        <path fill="var(--primary)"
                                            d="M16.604 11.048a5.67 5.67 0 0 0 .751-3.44c-.179-1.784-1.175-3.361-2.803-4.44l-1.105 1.666c1.119.742 1.8 1.799 1.918 2.974a3.693 3.693 0 0 1-1.072 2.986l-1.192 1.192l1.618.475C18.951 13.701 19 17.957 19 18h2c0-1.789-.956-5.285-4.396-6.952" />
                                        <path fill="var(--primary)"
                                            d="M9.5 12c2.206 0 4-1.794 4-4s-1.794-4-4-4s-4 1.794-4 4s1.794 4 4 4m0-6c1.103 0 2 .897 2 2s-.897 2-2 2s-2-.897-2-2s.897-2 2-2m1.5 7H8c-3.309 0-6 2.691-6 6v1h2v-1c0-2.206 1.794-4 4-4h3c2.206 0 4 1.794 4 4v1h2v-1c0-3.309-2.691-6-6-6" />
                                    </svg>
                                </span>
                            </li>
                            <li>
                                <span>{{ $course->lessons->count() }}</span>
                                <span>
                                    دروس
                                    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                        viewBox="0 0 24 24">
                                        <path fill="var(--primary)"
                                            d="M18 9c0-1.103-.897-2-2-2h-1.434l-2.418-4.029A2.008 2.008 0 0 0 10.434 2H5v2h5.434l1.8 3H4c-1.103 0-2 .897-2 2v9c0 1.103.897 2 2 2h12c1.103 0 2-.897 2-2v-3l4 2v-7l-4 2zm-1.998 9H4V9h12l.001 4H16v1l.001.001z" />
                                        <path fill="var(--primary)" d="M6 14h6v2H6z" />
                                    </svg>
                                </span>
                            </li>
                            <li>
                                <span>
                                    {{ $course->duration }}
                                    ساعة
                                </span>
                                <span>
                                    المدة
                                    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                        viewBox="0 0 24 24">
                                        <path fill="var(--primary)"
                                            d="M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10s-4.477 10-10 10m0-2a8 8 0 1 0 0-16a8 8 0 0 0 0 16m1-8h4v2h-6V7h2z" />
                                    </svg>
                                </span>
                            </li>
                            <li>
                                <span>{{ $course->language }}</span>
                                <span>
                                    اللغة
                                    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                        viewBox="0 0 24 24">
                                        <path fill="var(--primary)"
                                            d="M12 2C6.486 2 2 6.486 2 12v4.143C2 17.167 2.897 18 4 18h1a1 1 0 0 0 1-1v-5.143a1 1 0 0 0-1-1h-.908C4.648 6.987 7.978 4 12 4s7.352 2.987 7.908 6.857H19a1 1 0 0 0-1 1V18c0 1.103-.897 2-2 2h-2v-1h-4v3h6c2.206 0 4-1.794 4-4c1.103 0 2-.833 2-1.857V12c0-5.514-4.486-10-10-10" />
                                    </svg>
                                </span>
                            </li>
                            {{-- <li>
                                <span>courses/{{ $course->slug }}</span>
                                <span>
                                    عنوان الفيديو الفرعي
                                    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                        viewBox="0 0 24 24">
                                        <path fill="var(--primary)"
                                            d="M5 8h2V6h3.252L7.68 18H5v2h8v-2h-2.252L13.32 6H17v2h2V4H5z" />
                                    </svg>
                                </span>
                            </li> --}}
                            {{-- <li>
                                <span>
                                    @if ($course->has_certificate == 1)
                                        يوجد
                                    @else
                                        لا يوجد
                                    @endif
                                </span>
                                <span>
                                    الشهادة
                                    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                        viewBox="0 0 24 24">
                                        <path fill="var(--primary)"
                                            d="M2.06 14.68a1 1 0 0 0 .46.6l1.91 1.11v2.2a1 1 0 0 0 1 1h2.2l1.11 1.91a1 1 0 0 0 .86.5a1 1 0 0 0 .51-.14l1.9-1.1l1.91 1.1a1 1 0 0 0 1.37-.36l1.1-1.91h2.2a1 1 0 0 0 1-1v-2.2l1.91-1.11a1 1 0 0 0 .37-1.36L20.76 12l1.11-1.91a1 1 0 0 0-.37-1.36l-1.91-1.1v-2.2a1 1 0 0 0-1-1h-2.2l-1.1-1.91a1 1 0 0 0-.61-.46a1 1 0 0 0-.76.1L12 3.26l-1.9-1.1a1 1 0 0 0-1.36.36L7.63 4.43h-2.2a1 1 0 0 0-1 1v2.2l-1.9 1.1a1 1 0 0 0-.37 1.37l1.1 1.9l-1.1 1.91a1 1 0 0 0-.1.77m3.22-3.17L4.39 10l1.55-.9a1 1 0 0 0 .49-.86V6.43h1.78a1 1 0 0 0 .87-.5L10 4.39l1.54.89a1 1 0 0 0 1 0l1.55-.89l.91 1.54a1 1 0 0 0 .87.5h1.77v1.78a1 1 0 0 0 .5.86l1.54.9l-.89 1.54a1 1 0 0 0 0 1l.89 1.54l-1.54.9a1 1 0 0 0-.5.86v1.78h-1.83a1 1 0 0 0-.86.5l-.89 1.54l-1.55-.89a1 1 0 0 0-1 0l-1.51.89l-.89-1.54a1 1 0 0 0-.87-.5H6.43v-1.78a1 1 0 0 0-.49-.81l-1.55-.9l.89-1.54a1 1 0 0 0 0-1.05" />
                                    </svg>
                                </span>
                            </li> --}}
                        </ul>
                    </div>
                    <div class="mt-5">
                        <h4 class="fw-bold">نتائج الدورة</h4>
                        <p class="opacity-75 text-dark">{!! $course->course_result_desc !!}</p>
                    </div>

                    <div class="mb-4">
                        <h4 class="fw-bold">تعرف على المدرب</h4>
                        <div class="know_tech mb-5 mt-2">
                            <div class="head-knowtech" style="background-color: #c5b94a73;"></div>
                            <div class="footer-knowtech">
                                <img src="{{ $course->instructor->image }}" class="img-knowtech shadow-sm rounded-circle"
                                    width="150" alt="image">
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div>
                                        <h5 class="fw-bold ">{{ $course->instructor->name }}</h5>
                                        <p class="m-0">مدرس {{ $course->category->name }}</p>
                                    </div>
                                    <a class="btn btn-primary"
                                        href="{{ route('instructors.show', $course->instructor->username) }}">صفحة
                                        الأستاذ</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="mt-4 border p-3">
                        <h3 class="fw-bold">مخطط الدورة</h3>
                        <div class="mb-3 px-2">
                            @foreach ($chapters as $key => $chapter)
                                <span class="text-primary fw-bold">الفصل {{ $key }}</span>
                                <ol>
                                    @foreach ($lessons as $lesson)
                                        <li>{{ $lesson->name }}</li>
                                    @endforeach
                                </ol>
                            @endforeach
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade" tabindex="-1" id="introduction_video">
        <div class="modal-dialog modal-dialog-centered " style="">
            <div class="modal-content">
                <iframe src="https://player.vimeo.com/video/{{ $course->introduction_video }}?h={hash_parameter}"
                    frameborder="0" allowfullscreen="allowfullscreen">
                </iframe>
            </div>
        </div>
    </div>

    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-3 fw-bold" id="exampleModalLabel">خطط الاشتراكات</h1>
                    <i class="fa-solid fa-circle-xmark text-end text-primary fs-3" data-bs-dismiss="modal"></i>
                </div>
                <div class="modal-body ">
                    <div class="container-fluid">
                        <div class="row">
                            @foreach ($course->subscriptions as $subscription) 
                                @if($subscription->status == 1)
                                    <div class="col-12 col-lg-4 d-flex position-relative">
                                        {{-- @if($subscription->tag_image)
                                            <div class="rank">
                                                <img src="{{ asset($subscription->tag_image) }}" alt="SVG Image" />
                                            </div>  
                                        @endif --}}
                                        <div class="border rounded-3 p-3 w-100 mx-auto d-flex flex-column justify-content-between">
                                            <div class="position-relative">
                                                <div class="mt-3 mb-4">
                                                    <h5 class="text-center fw-bold">{{ $subscription->name }}</h5>
                                                    <div class="text-center my-3">
                                                        <h5 class="m-0"><span class="fs-2 fw-bolder">{{ $subscription->pivot->price }}</span> / للكورس </h5>
                                                        <div class="text-muted">الدفع على {{ $subscription->payments_number }}</div>
                                                    </div>
                                                </div>
                                                {{-- <ul class="list-unstyled text-start mt-3">
                                                    <li class="mb-2">{!! $subscription->freature($course->id)->description !!}</li>

                                                    @foreach ($subscription->subscriptionFeatures as $subscription_feature)
                                                        <li class="mb-2"><i class="fas fa-check-circle"></i>{{ $subscription_feature->name }}</li>
                                                    @endforeach
                                                </ul> --}}
                                                <ul class="list-unstyled text-start mt-3">
                                                    @php
                                                        // تقسيم النص إلى أسطر بناءً على النقطة
                                                        $lines = preg_split('/\.\s*/', $subscription->freature($course->id)->description, -1, PREG_SPLIT_NO_EMPTY);
                                                    @endphp
                                                
                                                    @foreach ($lines as $line)
                                                        <li class="mb-2">
                                                            <i class="fas fa-check-circle text-success me-2"></i> <!-- الأيقونة -->
                                                            {{ $line }}
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                            <div class="text-center my-2">
                                                <a href="{{ route('checkout.index', ['course' => $course->slug, 'subscription_id' => $subscription->id ]) }}" class="btn btn-primary w-100"
                                                    type="submit">اختر الخطة</a>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach

                            {{-- <div class="col-12 col-lg-4 d-flex position-relative">
                                <div class="rank">
                                    <svg fill="#000000" width="24px" height="24px" viewBox="0 0 32 32"
                                        version="1.0" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M31.835 9.233l-4.371-8.358c-0.255-0.487-0.915-0.886-1.464-0.886h-10.060c-0.011-0.001-0.022-0.003-0.033-0.004-0.009 0-0.018 0.003-0.027 0.004h-9.88c-0.55 0-1.211 0.398-1.47 0.883l-4.359 8.197c-0.259 0.486-0.207 1.248 0.113 1.696l15.001 20.911c0.161 0.224 0.375 0.338 0.588 0.338 0.212 0 0.424-0.11 0.587-0.331l15.247-20.758c0.325-0.444 0.383-1.204 0.128-1.691zM29.449 8.988h-5.358l2.146-6.144zM17.979 1.99h6.436l-1.997 5.716zM20.882 8.988h-9.301l4.396-6.316zM9.809 8.034l-2.006-6.044h6.213zM21.273 10.988l-5.376 15.392-5.108-15.392h10.484zM13.654 25.971l-10.748-14.983h5.776zM23.392 10.988h5.787l-11.030 15.018zM5.89 2.575l2.128 6.413h-5.539z">
                                        </path>
                                    </svg>
                                </div>
                                <div
                                    class="border rounded-3 p-3 w-100 mx-auto d-flex flex-column justify-content-between  ">
                                    <div class="position-relative">
                                        <div class="mt-3 mb-4">
                                            <h5 class="text-center fw-bold">الاشتراك الماسي</h5>
                                            <div class="text-center my-3">
                                                <h5 class="m-0"><span class="fs-2 fw-bolder">299$</span> / للكورس </h5>
                                                <div class="text-muted">الدفع على 3 دفعات</div>
                                            </div>
                                        </div>
                                        <ul class="list-unstyled text-start mt-3">
                                            <li class="mb-2"><i class="fas fa-check-circle"></i>شرح كامل للمقدر</li>
                                            <li class="mb-2"><i class="fas fa-check-circle"></i> حل ومراجعة الواجبات
                                            </li>
                                            <li class="mb-2"><i class="fas fa-check-circle"></i> الاضافة في قروب واتس اب
                                                للمناقشة
                                                والاستفسار</li>
                                            <li class="mb-2"><i class="fas fa-check-circle"></i>خصم 10% من قيمة اي كورس
                                                اخر على
                                                المنصة </li>
                                            <li class="mb-2"><i class="fas fa-check-circle"></i>عائد 10% من قيمة الكورس
                                                في حال
                                                الحصول على A+ </li>
                                        </ul>
                                    </div>
                                    <div class="text-center my-2">
                                        <button class="btn fw-bold btn-primary w-100 py-2 shadow-sm rounded-pill "
                                            type="submit">اختر الخطة</button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-lg-4 d-flex position-relative">
                                <div class="rank">

                                    <svg height="24px" width="24px" version="1.0" id="_x32_"
                                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                        viewBox="0 0 512 512" xml:space="preserve">
                                        <style type="text/css">
                                            .st0 {
                                                fill: #000000;
                                            }
                                        </style>
                                        <g>
                                            <path class="st0"
                                                d="M355.432,371.022c-0.007,0-0.007,0-0.014,0.007c-0.007,0.007-0.014,0.014-0.028,0.021L355.432,371.022z" />
                                            <path class="st0"
                                                d="M364.842,362.601l-0.007,0.007c-0.008,0.006-0.008,0.014-0.014,0.021L364.842,362.601z" />
                                            <path class="st0"
                                                d="M147.158,362.601l0.057,0.064c-0.007-0.007-0.007-0.007-0.007-0.015c-0.007-0.007-0.022-0.021-0.028-0.028L147.158,362.601z" />
                                            <path class="st0"
                                                d="M217.769,341.982l-0.15-0.035c0.007,0,0.014,0.006,0.014,0.006c0.007,0,0.007,0,0.007,0L217.769,341.982z" />
                                            <path class="st0"
                                                d="M448.893,179.946c-4.722-7.404-10.405-12.787-14.701-17.56c-2.148-2.34-3.946-4.466-5.128-6.159
                                                    c-1.202-1.7-1.7-2.916-1.792-3.301c-0.107-0.398-0.236-1.18-0.228-2.339c-0.05-2.938,0.946-8.051,2.325-13.904
                                                    c1.309-5.91,3.001-12.554,3.059-20.284c0-5.185-0.889-11.244-4.225-17.019c-1.885-3.264-4.296-5.96-6.806-8.108
                                                    c-4.438-3.762-9.104-5.995-13.499-7.759c-6.601-2.596-12.909-4.182-17.845-5.874c-2.454-0.825-4.544-1.658-6.031-2.425
                                                    c-1.508-0.755-2.368-1.43-2.674-1.75l-0.007-0.014c-0.491-0.42-1.771-2.283-2.987-5.448c-1.92-4.722-3.628-11.756-6.33-19.196
                                                    c-1.394-3.734-3.073-7.639-5.604-11.536c-2.525-3.862-6.067-7.817-10.974-10.654c-5.789-3.336-11.841-4.232-17.026-4.225
                                                    c-7.732,0.05-14.374,1.75-20.284,3.058c-5.853,1.38-10.974,2.376-13.904,2.326c-1.166,0.007-1.942-0.121-2.34-0.234
                                                    c-0.505-0.079-2.503-1.025-5.12-3.151c-3.99-3.13-8.99-8.4-15.114-13.506c-3.101-2.546-6.55-5.092-10.747-7.19
                                                    C266.75,1.615,261.672,0,255.996,0c-7.617,0.014-13.954,2.831-18.868,5.925c-7.397,4.729-12.781,10.412-17.553,14.7
                                                    c-2.34,2.155-4.466,3.954-6.159,5.128c-1.7,1.202-2.909,1.7-3.293,1.786c-0.412,0.114-1.187,0.242-2.346,0.234
                                                    c-2.931,0.05-8.044-0.946-13.897-2.326c-5.918-1.315-12.56-3.008-20.298-3.066c-5.185,0-11.238,0.897-17.013,4.218l-0.149,0.086
                                                    l0.121-0.064c-3.257,1.885-5.946,4.295-8.086,6.806c-3.756,4.438-5.989,9.097-7.753,13.492c-2.588,6.607-4.174,12.908-5.867,17.844
                                                    c-0.832,2.461-1.665,4.545-2.426,6.038c-0.76,1.5-1.429,2.361-1.742,2.66c-0.434,0.491-2.304,1.779-5.469,3.002
                                                    c-4.73,1.92-11.763,3.62-19.203,6.33c-3.734,1.387-7.638,3.066-11.536,5.604c-3.862,2.525-7.81,6.074-10.647,10.981
                                                    c-3.336,5.775-4.232,11.834-4.232,17.026c0.058,7.731,1.758,14.374,3.066,20.291c1.387,5.853,2.383,10.968,2.334,13.897
                                                    c0,1.16-0.121,1.942-0.236,2.34l0.007-0.014c-0.085,0.512-1.038,2.518-3.172,5.128c-3.129,3.997-8.4,8.99-13.506,15.114
                                                    c-2.546,3.094-5.1,6.543-7.198,10.739c-2.077,4.161-3.692,9.238-3.692,14.914c0.014,7.617,2.831,13.961,5.924,18.876
                                                    c4.73,7.404,10.42,12.795,14.715,17.56c2.155,2.346,3.954,4.466,5.135,6.166c1.202,1.7,1.7,2.91,1.792,3.301l0.064,0.248
                                                    l-0.072-0.263c0.114,0.406,0.236,1.181,0.236,2.34c0.049,2.93-0.946,8.044-2.334,13.897c-1.308,5.917-3.008,12.56-3.066,20.291
                                                    c0,5.199,0.897,11.252,4.232,17.027c1.877,3.258,4.289,5.96,6.806,8.101c4.431,3.77,9.096,6.003,13.499,7.766
                                                    c6.6,2.596,12.908,4.175,17.844,5.868c2.461,0.832,4.545,1.664,6.038,2.425c1.5,0.761,2.361,1.43,2.66,1.749
                                                    c0.455,0.406,1.579,1.992,2.696,4.73c1.138,2.703,2.283,6.386,3.535,10.49l-0.008-0.028c1.067,3.506,2.226,7.311,3.777,11.251
                                                    c1.564,3.926,3.498,8.037,6.55,12.041c1.258,1.672,2.788,3.286,4.502,4.808l-45.155,97.515l62.516-1.87L208.074,512l44.288-95.666
                                                    l44.274,95.659l39.024-48.897l62.516,1.871l-43.37-93.646c0.206-0.114,0.412-0.178,0.611-0.292c3.976-2.297,7.063-5.32,9.417-8.42
                                                    c3.3-4.367,5.306-8.834,6.927-13.073c2.39-6.358,3.926-12.404,5.568-17.105c0.797-2.347,1.601-4.324,2.34-5.732
                                                    c0.726-1.422,1.373-2.233,1.672-2.525c0.441-0.497,2.312-1.778,5.477-3.001c4.73-1.92,11.763-3.627,19.196-6.33
                                                    c3.734-1.387,7.638-3.065,11.536-5.605c3.862-2.518,7.809-6.067,10.647-10.974c3.343-5.782,4.232-11.842,4.232-17.027
                                                    c-0.05-7.73-1.75-14.373-3.059-20.283c-1.379-5.854-2.375-10.968-2.325-13.905c-0.008-1.166,0.121-1.942,0.228-2.34
                                                    c0.092-0.512,1.038-2.518,3.164-5.128c3.129-3.99,8.393-8.99,13.499-15.114c2.546-3.094,5.099-6.55,7.19-10.739
                                                    c2.077-4.161,3.692-9.239,3.692-14.915C454.803,191.197,451.987,184.86,448.893,179.946z M424.228,202.185
                                                    c-1.977,3.279-6.536,8.016-11.529,13.4c-2.489,2.731-5.092,5.682-7.518,9.138c-2.397,3.457-4.702,7.475-6.045,12.461
                                                    c-0.925,3.442-1.224,6.764-1.224,9.864c0.05,7.774,1.743,14.474,3.058,20.398c1.38,5.86,2.376,10.959,2.326,13.79
                                                    c0,0.946-0.086,1.615-0.172,1.985l-0.142,0.455l-0.52,0.54c-0.704,0.633-2.546,1.749-5.32,2.831
                                                    c-4.146,1.672-10.071,3.221-16.429,5.348c-3.186,1.089-6.515,2.333-9.9,4.054c-3.378,1.721-6.863,3.925-10.064,7.119
                                                    c-4.125,4.147-6.608,8.712-8.514,13.015c-2.816,6.48-4.424,12.724-6.095,17.902c-1.586,5.178-3.364,9.132-4.495,10.491
                                                    l-0.021,0.028l-0.562,0.633l-0.17,0.135l-0.1,0.064l0.05-0.036l-0.449,0.143c-0.369,0.085-1.031,0.17-1.984,0.17
                                                    c-2.824,0.05-7.923-0.946-13.791-2.326c-5.924-1.316-12.617-3.008-20.39-3.058c-3.108,0-6.422,0.299-9.865,1.216l-0.306,0.085
                                                    l-0.86,0.27l0.007,0.014c-8.009,2.561-13.435,7.091-18.214,11.202c-4.765,4.218-8.876,8.357-12.34,11.131l0.022-0.014
                                                    c-1.992,1.614-3.713,2.738-4.879,3.286c-1.194,0.569-1.671,0.583-1.799,0.583c-0.121,0-0.598-0.014-1.792-0.583
                                                    c-1.16-0.548-2.873-1.665-4.844-3.265c-3.527-2.831-7.731-7.091-12.624-11.394c-4.95-4.232-10.618-8.926-19.103-11.309
                                                    c-3.442-0.924-6.756-1.223-9.865-1.223c-7.766,0.05-14.466,1.742-20.39,3.058c-5.86,1.38-10.967,2.376-13.797,2.326
                                                    c-0.946,0-1.615-0.085-1.985-0.17l-0.455-0.143l-0.021-0.014l-0.725-0.761l-0.015-0.021l-0.021-0.022
                                                    c-0.654-0.846-1.643-2.61-2.61-5.085c-0.982-2.468-1.956-5.583-3.001-9.018l-0.007-0.028c-1.245-4.04-2.567-8.528-4.502-13.179
                                                    c-1.956-4.63-4.509-9.594-8.976-14.103c-4.907-4.85-10.327-7.46-15.327-9.48c-7.517-2.938-14.7-4.63-19.85-6.572
                                                    c-2.553-0.939-4.53-1.899-5.661-2.646c-1.167-0.775-1.38-1.166-1.394-1.194l-0.007-0.015l-0.142-0.448
                                                    c-0.079-0.37-0.171-1.031-0.171-1.985c-0.05-2.824,0.946-7.923,2.334-13.783c1.315-5.924,3.015-12.624,3.065-20.405
                                                    c0-3.101-0.306-6.416-1.216-9.85l-0.007-0.015c-1.836-6.657-5.228-11.557-8.528-15.754c-5.028-6.237-10.363-11.251-13.827-15.504
                                                    c-1.735-2.091-2.966-3.919-3.57-5.164c-0.626-1.273-0.648-1.785-0.648-1.942c-0.014-0.149,0.072-1.166,1.452-3.364
                                                    c1.984-3.271,6.55-8.016,11.543-13.392c2.489-2.731,5.099-5.682,7.518-9.138c2.404-3.457,4.708-7.475,6.06-12.461l0.007-0.014
                                                    c0.91-3.442,1.216-6.75,1.216-9.851c-0.05-7.78-1.75-14.48-3.065-20.404c-1.388-5.86-2.383-10.96-2.334-13.784
                                                    c0-0.953,0.092-1.614,0.171-1.984l0.142-0.448l0.007-0.014l0.52-0.548c0.697-0.626,2.546-1.743,5.313-2.824
                                                    c4.146-1.678,10.078-3.229,16.436-5.356c3.186-1.081,6.522-2.333,9.908-4.054c3.37-1.721,6.863-3.934,10.064-7.12
                                                    c4.843-4.907,7.447-10.32,9.459-15.312c2.937-7.51,4.637-14.694,6.579-19.85c0.939-2.56,1.899-4.544,2.653-5.676
                                                    c0.746-1.124,1.124-1.351,1.18-1.387l0.448-0.142c0.377-0.086,1.046-0.178,1.992-0.178c2.837-0.05,7.937,0.946,13.797,2.334
                                                    c5.925,1.315,12.624,3.008,20.398,3.058c3.101,0,6.415-0.298,9.857-1.224c6.65-1.821,11.557-5.206,15.761-8.513
                                                    c6.23-5.014,11.259-10.356,15.511-13.819c2.092-1.743,3.919-2.966,5.164-3.578c1.273-0.626,1.785-0.64,1.928-0.64
                                                    c0.15-0.015,1.174,0.071,3.378,1.458c3.272,1.977,8.023,6.543,13.4,11.536c2.731,2.489,5.683,5.092,9.14,7.51
                                                    c3.456,2.404,7.474,4.701,12.46,6.053c3.436,0.918,6.75,1.216,9.858,1.216c7.774-0.05,14.473-1.743,20.398-3.058
                                                    c5.868-1.388,10.967-2.383,13.791-2.326c0.952-0.007,1.614,0.086,1.984,0.164l0.448,0.142l0.548,0.519
                                                    c0.634,0.704,1.75,2.554,2.831,5.327c1.671,4.147,3.222,10.072,5.348,16.43c1.088,3.194,2.34,6.522,4.054,9.908
                                                    c1.728,3.37,3.934,6.863,7.126,10.064l0.235,0.227l-0.242-0.242c4.915,4.851,10.326,7.461,15.32,9.481
                                                    c7.518,2.937,14.701,4.63,19.843,6.579c2.56,0.932,4.537,1.892,5.668,2.646c1.167,0.775,1.387,1.173,1.409,1.202l0.134,0.448
                                                    c0.085,0.369,0.172,1.031,0.172,1.984c0.049,2.831-0.946,7.93-2.326,13.791c-1.315,5.925-3.008,12.624-3.058,20.398
                                                    c0,3.1,0.298,6.422,1.216,9.865c1.835,6.656,5.228,11.557,8.528,15.76c5.021,6.23,10.356,11.245,13.819,15.497
                                                    c1.735,2.092,2.958,3.919,3.563,5.164c0.626,1.273,0.648,1.792,0.648,1.942C425.7,198.971,425.615,199.988,424.228,202.185z" />
                                            <path class="st0" d="M255.996,77.679c-66.904,0.007-121.128,54.231-121.135,121.135c-0.007,34.971,14.857,66.556,38.591,88.639
                                                c19.978,18.656,46.379,30.612,75.481,32.282h0.007c0.022,0,0.043,0.007,0.064,0.007l-0.036-0.007
                                                c2.362,0.15,4.709,0.213,7.027,0.213c66.912-0.006,121.128-54.223,121.135-121.135C377.124,131.91,322.908,77.686,255.996,77.679z
                                                M326.208,269.019c-18.008,17.987-42.758,29.075-70.212,29.081c-1.949,0-3.841-0.049-5.675-0.17l-0.079-0.007
                                                c-23.897-1.358-45.461-11.13-61.89-26.45c-19.501-18.179-31.635-43.932-31.642-72.658c0.007-27.453,11.095-52.203,29.081-70.204
                                                c18.001-17.987,42.752-29.075,70.205-29.082c27.453,0.007,52.203,11.095,70.204,29.082c17.987,18.001,29.075,42.751,29.082,70.204
                                                C355.276,226.268,344.188,251.025,326.208,269.019z" />
                                        </g>
                                    </svg>
                                </div>
                                <div
                                    class="border rounded-3 p-3 w-100 mx-auto d-flex flex-column justify-content-between ">
                                    <div>
                                        <h5 class="text-center fw-bold">الاشتراك الذهبي</h5>
                                        <div class="text-center my-3">
                                            <h5 class="m-0"><span class="fs-2 fw-bolder">599$</span> / للكورس </h5>
                                            <div class="text-muted">الدفع على 4 دفعات</div>
                                        </div>
                                    </div>
                                    <ul class="list-unstyled text-start mt-3">
                                        <li class="mb-2"><i class="fas fa-check-circle"></i> شرح كامل للمقدر</li>
                                        <li class="mb-2"><i class="fas fa-check-circle"></i> حل ومراجعة الواجبات</li>
                                        <li class="mb-2"><i class="fas fa-check-circle"></i> المساعدة في حل الكوزات</li>
                                        <li class="mb-2"><i class="fas fa-check-circle"></i> الاضافة في قروب واتس اب
                                            للمناقشة
                                            والاستفسار</li>
                                        <li class="mb-2"><i class="fas fa-check-circle"></i> لقائين خاص زوم , كل لقاء
                                            مدته 45
                                            دقيقة</li>
                                        <li class="mb-2"><i class="fas fa-check-circle"></i> خصم 15% من قيمة اي كورس اخر
                                            على
                                            المنصة</li>
                                        <li class="mb-2"><i class="fas fa-check-circle"></i> عائد 10% من قيمة الكورس في
                                            حال
                                            الحصول على A</li>
                                        <li class="mb-2"><i class="fas fa-check-circle"></i> عائد 20% من قيمة الكورس في
                                            حال
                                            الحصول على A+</li>
                                    </ul>
                                    <div class="text-center my-2">
                                        <button class="btn fw-bold btn-primary w-100 py-2 shadow-sm rounded-pill "
                                            type="submit">اختر الخطة</button>
                                    </div>
                                </div>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('js')
    <script src="{{ asset('admin_assets/js/axios.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/toastr.min.js') }}"></script>

    <script>
        $('.lesson').on('click', function(e) {
            e.preventDefault();
            let $this = $(e.currentTarget);
            // let id = $this.data("id");
            let url = $(this).data("url");

            axios.get(`${url}`).then(response => {
                if (response.data.status == true) {
                    $("#online_courses_modal .modal-content").empty().html(response.data.item.render);
                    $("#online_courses_modal").modal("show");
                } else {
                    toastr.options = {
                        "closeButton": false,
                        "debug": false,
                        "newestOnTop": false,
                        "progressBar": false,
                        "positionClass": "toast-bottom-left",
                        "preventDuplicates": false,
                        "onclick": null,
                        "showDuration": "300",
                        "hideDuration": "1000",
                        "timeOut": "5000",
                        "extendedTimeOut": "1000",
                        "showEasing": "swing",
                        "hideEasing": "linear",
                        "showMethod": "fadeIn",
                        "hideMethod": "fadeOut"
                    }
                    toastr['error'](response.data.message);
                }
            });
        });
    </script>
@endsection
