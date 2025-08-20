<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @if ($lang=='ar' ) dir="rtl" direction="rtl"
    style="direction:rtl;" @endif>

<!--begin::Head-->
@include('frontend.layouts.head')
<!--end::Head-->

<!--begin::Body-->

<body data-kt-name="metronic" id="kt_body" class="header-tablet-and-mobile-fixed aside-enabled">
    <!-- <div class="curtain">
        <div class="left-half"></div>
        <div class="right-half"></div>
        <img class="logo" src="{{ asset('frontend/assets/images/W-logo.jpeg')}}" style="width:150px"  alt="Logo">
    </div> -->

    <main class="">
        <header>
            <nav class="navbar navbar-expand-md bg-body-tertiary" id="navbar">
                <div class="container-fluid px-4">
                    <a class="navbar-brand" href="{{ route('home') }}">
                        <img width="75" alt="logo" src="{{ asset('frontend/assets/images/logo.png')}}" />
                    </a>
                    <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false"
                        aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarText">
                        <ul class="navbar-nav mx-auto mb-2 mb-lg-0 HeadernavbarText align-items-center">
                            <li class="nav-item m-1">
                                <a class="nav-link active" aria-current="page" href="{{ route('home') }}">الرئيسية</a>
                            </li>
                            <li class="nav-item m-1">
                                <a class="nav-link" href="{{ route('student.courses') }}">دوراتي</a>
                            </li>
                            <li class="nav-item m-1">
                                <a class="nav-link" href="{{ route('library.categories.index') }}">المكتبة</a>
                            </li>
                            <li class="nav-item m-1">
                                <a class="nav-link" href="{{ route('courses.index') }}">الدورات</a>
                            </li>
                            <li class="nav-item m-1">
                                <a class="nav-link" href="{{ route('home') }}#saidAbout">قالو عنا</a>
                            </li>
                            <li class="nav-item m-1">
                                <a class="nav-link" href="{{ route('contact_us') }}">تواصل معنا</a>
                            </li>
                        </ul>
                        @if (auth()->guard('student')->check() || auth()->guard()->check())
                        <ul class="navbar-nav mx-0 mb-2 mb-lg-0 align-items-center">
                            <li class="nav-item m-1">
                                <a class="btn btn-primary" href="{{ route('student.profile') }}">
                                    حسابي
                                    <svg xmlns="http://www.w3.org/2000/svg" class="pb-1" width="20" height="20"
                                        viewBox="0 0 24 24">
                                        <path fill="currentColor" d="m13 16l5-4l-5-4v3H4v2h9z" />
                                        <path fill="currentColor"
                                            d="M20 3h-9c-1.103 0-2 .897-2 2v4h2V5h9v14h-9v-4H9v4c0 1.103.897 2 2 2h9c1.103 0 2-.897 2-2V5c0-1.103-.897-2-2-2" />
                                    </svg>
                                </a>
                                <a class="btn btn-primary" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    تسجيل خروج
                                    <svg xmlns="http://www.w3.org/2000/svg" class="pb-1" width="20" height="20"
                                        viewBox="0 0 24 24">
                                        <path fill="currentColor" d="m13 16l5-4l-5-4v3H4v2h9z" />
                                        <path fill="currentColor"
                                            d="M20 3h-9c-1.103 0-2 .897-2 2v4h2V5h9v14h-9v-4H9v4c0 1.103.897 2 2 2h9c1.103 0 2-.897 2-2V5c0-1.103-.897-2-2-2" />
                                    </svg>
                                </a>
                            </li>
                        </ul>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                        @else
                        <ul class="navbar-nav mx-0 mb-2 mb-lg-0 align-items-center">
                            <li class="nav-item m-1">
                                <a class="btn btn-primary" href="{{ route('register') }}">
                                    انشاء حساب
                                    <svg xmlns="http://www.w3.org/2000/svg" class="pb-1" width="20" height="20"
                                        viewBox="0 0 24 24">
                                        <path fill="currentColor"
                                            d="M19 8h-2v3h-3v2h3v3h2v-3h3v-2h-3zM4 8a3.91 3.91 0 0 0 4 4a3.91 3.91 0 0 0 4-4a3.91 3.91 0 0 0-4-4a3.91 3.91 0 0 0-4 4m6 0a1.91 1.91 0 0 1-2 2a1.91 1.91 0 0 1-2-2a1.91 1.91 0 0 1 2-2a1.91 1.91 0 0 1 2 2M4 18a3 3 0 0 1 3-3h2a3 3 0 0 1 3 3v1h2v-1a5 5 0 0 0-5-5H7a5 5 0 0 0-5 5v1h2z" />
                                    </svg>
                                </a>
                            </li>
                            <li class="nav-item m-1">
                                <a class="btn btn-primary" href="{{ route('login') }}">
                                    تسجيل دخول
                                    <svg xmlns="http://www.w3.org/2000/svg" class="pb-1" width="20" height="20"
                                        viewBox="0 0 24 24">
                                        <path fill="currentColor" d="m13 16l5-4l-5-4v3H4v2h9z" />
                                        <path fill="currentColor"
                                            d="M20 3h-9c-1.103 0-2 .897-2 2v4h2V5h9v14h-9v-4H9v4c0 1.103.897 2 2 2h9c1.103 0 2-.897 2-2V5c0-1.103-.897-2-2-2" />
                                    </svg>
                                </a>
                            </li>
                        </ul>
                        @endif
                    </div>
                </div>
            </nav>
        </header>

        <div style="height: 40px;"></div>

        @yield('content')

        <div style="height: 75px;min-height: calc(40vh - 40px);"></div>

        <footer>
            <div class="bg-footer1 pb-0">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-md-6 col-lg-3 mb-3 text-center text-lg-start">
                            <a href="#">
                                <img src="{{ asset('frontend/assets/images/logo.png')}}" class="img-fluid w-50 "
                                    alt="" />
                            </a>
                            <p class="text-justify text-lg-start mt-3">
                                {{ $settings->valueOf('site_description') }}
                            </p>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3 mb-3">
                            <div class="d-flex flex-column align-items-center footer-listText">
                                <b>روابط سريعة</b>
                                <a href="{{ route('home') }}">الرئيسية</a>
                                <a href="{{ route('library.categories.index') }}">المكتبة</a>
                                <a href="{{ route('courses.index') }}">الدورات</a>
                                <a href="{{ route('home') }}#saidAbout">قالو عنا</a>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3 mb-3">
                            <div class="d-flex flex-column align-items-center footer-listText">
                                <b>الدعم الفني</b>
                                <a href="{{ route('contact_us') }}">تواصل معنا</a>
                                <a href="{{ route('pages.privacy_policy') }}">سياسة الخصوصية</a>

                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3 mb-3">
                            <div class="d-flex flex-column align-items-center  footer-listText">
                                <b class="w-100">تواصل معنا</b>
                                <a href="#" class="row lg-w-75">
                                    <span class="col">{{ $settings->valueOf('address') }} </span>

                                    <span class="position-relative col-auto">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                            viewBox="0 0 24 24">
                                            <path fill="currentColor"
                                                d="M12 14c2.206 0 4-1.794 4-4s-1.794-4-4-4s-4 1.794-4 4s1.794 4 4 4m0-6c1.103 0 2 .897 2 2s-.897 2-2 2s-2-.897-2-2s.897-2 2-2" />
                                            <path fill="currentColor"
                                                d="M11.42 21.814a.998.998 0 0 0 1.16 0C12.884 21.599 20.029 16.44 20 10c0-4.411-3.589-8-8-8S4 5.589 4 9.995c-.029 6.445 7.116 11.604 7.42 11.819M12 4c3.309 0 6 2.691 6 6.005c.021 4.438-4.388 8.423-6 9.73c-1.611-1.308-6.021-5.294-6-9.735c0-3.309 2.691-6 6-6" />
                                        </svg>
                                    </span>
                                </a>
                                <a href="tel:{{ $settings->valueOf('phone') }}" class="font-monospace row lg-w-75">
                                    <span class="col">{{ $settings->valueOf('phone') }} </span>

                                    <span class="position-relative col-auto">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                            viewBox="0 0 24 24">
                                            <path fill="currentColor"
                                                d="M16.57 22a2 2 0 0 0 1.43-.59l2.71-2.71a1 1 0 0 0 0-1.41l-4-4a1 1 0 0 0-1.41 0l-1.6 1.59a7.55 7.55 0 0 1-3-1.59a7.62 7.62 0 0 1-1.59-3l1.59-1.6a1 1 0 0 0 0-1.41l-4-4a1 1 0 0 0-1.41 0L2.59 6A2 2 0 0 0 2 7.43A15.28 15.28 0 0 0 6.3 17.7A15.28 15.28 0 0 0 16.57 22M6 5.41L8.59 8L7.3 9.29a1 1 0 0 0-.3.91a10.12 10.12 0 0 0 2.3 4.5a10.08 10.08 0 0 0 4.5 2.3a1 1 0 0 0 .91-.27L16 15.41L18.59 18l-2 2a13.28 13.28 0 0 1-8.87-3.71A13.28 13.28 0 0 1 4 7.41zM20 11h2a8.81 8.81 0 0 0-9-9v2a6.77 6.77 0 0 1 7 7" />
                                            <path fill="currentColor" d="M13 8c2.1 0 3 .9 3 3h2c0-3.22-1.78-5-5-5z" />
                                        </svg>
                                    </span>
                                </a>
                                <div class="d-flex">
                                    <!-- Instagram -->
                                    <a href="https://instagram.com/{{ $settings->valueOf('instagram') }}" target="_blank">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                                            <path fill="currentColor"
                                                d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4zm9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8A1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5a5 5 0 0 1-5 5a5 5 0 0 1-5-5a5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3a3 3 0 0 0 3 3a3 3 0 0 0 3-3a3 3 0 0 0-3-3" />
                                        </svg>
                                    </a>
                                    <!-- WhatsApp -->
                                    <a href="https://wa.me/{{ $settings->valueOf('whatsapp') }}?text=مرحبا" target="_blank" class="ps-3 font-monospace">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                                            <path fill="currentColor"
                                                d="M19.05 4.91A9.816 9.816 0 0 0 12.04 2c-5.46 0-9.91 4.45-9.91 9.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21c5.46 0 9.91-4.45 9.91-9.91c0-2.65-1.03-5.14-2.9-7.01m-7.01 15.24c-1.48 0-2.93-.4-4.2-1.15l-.3-.18l-3.12.82l.83-3.04l-.2-.31a8.264 8.264 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24c2.2 0 4.27.86 5.82 2.42a8.183 8.183 0 0 1 2.41 5.83c.02 4.54-3.68 8.23-8.22 8.23m4.52-6.16c-.25-.12-1.47-.72-1.69-.81c-.23-.08-.39-.12-.56.12c-.17.25-.64.81-.78.97c-.14.17-.29.19-.54.06c-.25-.12-1.05-.39-1.99-1.23c-.74-.66-1.23-1.47-1.38-1.72c-.14-.25-.02-.38.11-.51c.11-.11.25-.29.37-.43s.17-.25.25-.41c.08-.17.04-.31-.02-.43s-.56-1.34-.76-1.84c-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.43.06-.66.31c-.22.25-.86.85-.86 2.07c0 1.22.89 2.4 1.01 2.56c.12.17 1.75 2.67 4.23 3.74c.59.26 1.05.41 1.41.52c.59.19 1.13.16 1.56.1c.48-.07 1.47-.6 1.67-1.18c.21-.58.21-1.07.14-1.18s-.22-.16-.47-.28" />
                                        </svg>
                                    </a>
                                    <!-- TikTok -->
                                    <a href="https://www.tiktok.com/{{ $settings->valueOf('tiktok') }}" target="_blank" class="ps-3 font-monospace">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-tiktok" viewBox="0 0 16 16">
                                            <path
                                                d="M9 0h1.98c.144.715.54 1.617 1.235 2.512C12.895 3.389 13.797 4 15 4v2c-1.753 0-3.07-.814-4-1.829V11a5 5 0 1 1-5-5v2a3 3 0 1 0 3 3z" />
                                        </svg>
                                    </a>
                                    <!-- YouTube -->
                                    <a href="https://www.youtube.com/{{ $settings->valueOf('youtube') }}" target="_blank" class="ps-3 font-monospace">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 576 512">
                                            <path
                                                d="M549.7 124.1c-6.3-23.7-24.8-42.3-48.3-48.6C458.8 64 288 64 288 64S117.2 64 74.6 75.5c-23.5 6.3-42 24.9-48.3 48.6-11.4 42.9-11.4 132.3-11.4 132.3s0 89.4 11.4 132.3c6.3 23.7 24.8 41.5 48.3 47.8C117.2 448 288 448 288 448s170.8 0 213.4-11.5c23.5-6.3 42-24.2 48.3-47.8 11.4-42.9 11.4-132.3 11.4-132.3s0-89.4-11.4-132.3zm-317.5 213.5V175.2l142.7 81.2-142.7 81.2z" />
                                        </svg>
                                    </a>
                                    <!-- Telegram -->
                                    <a href="https://t.me/{{ $settings->valueOf('telegram') }}" target="_blank" class="ps-3 font-monospace">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 496 512">
                                            <path
                                                d="M248 8C111 8 0 119 0 256S111 504 248 504 496 393 496 256 385 8 248 8zM363 176.7c-3.7 39.2-19.9 134.4-28.1 178.3-3.5 18.6-10.3 24.8-16.9 25.4-14.4 1.3-25.3-9.5-39.3-18.7-21.8-14.3-34.2-23.2-55.3-37.2-24.5-16.1-8.6-25 5.3-39.5 3.7-3.8 67.1-61.5 68.3-66.7 .2-.7 .3-3.1-1.2-4.4s-3.6-.8-5.1-.5q-3.3 .7-104.6 69.1-14.8 10.2-26.9 9.9c-8.9-.2-25.9-5-38.6-9.1-15.5-5-27.9-7.7-26.8-16.3q.8-6.7 18.5-13.7 108.4-47.2 144.6-62.3c68.9-28.6 83.2-33.6 92.5-33.8 2.1 0 6.6 .5 9.6 2.9a10.5 10.5 0 0 1 3.5 6.7A43.8 43.8 0 0 1 363 176.7z" />
                                        </svg>
                                    </a>
                                    <!-- Twitter -->
                                    <a href="https://twitter.com/{{ $settings->valueOf('twitter') }}" target="_blank" class="ps-3 font-monospace">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16">
                                            <path fill="currentColor"
                                                d="M9.294 6.928L14.357 1h-1.2L8.762 6.147 5.25 1H1.2l5.31 7.784L1.2 15h1.2l4.642-5.436L10.751 15h4.05zM7.651 8.852l-.538-.775L2.832 1.91h1.843l3.454 4.977.538.775 4.491 6.47h-1.843z" />
                                        </svg>
                                    </a>
                                    <!-- LinkedIn -->
                                    <a href="https://linkedin.com/in/{{ $settings->valueOf('linkedin') }}" target="_blank" class="ps-3 font-monospace">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                                            <path fill="currentColor"
                                                d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2zm-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.32 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93zM6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37z" />
                                        </svg>
                                    </a>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <hr />
                    <div class="row">

                    <p class="text-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="currentColor" d="M12 22c5.421 0 10-4.579 10-10S17.421 2 12 2S2 6.579 2 12s4.579 10 10 10m0-18c4.337 0 8 3.663 8 8s-3.663 8-8 8s-8-3.663-8-8s3.663-8 8-8"/><path fill="currentColor" d="M12 17c.901 0 2.581-.168 3.707-1.292l-1.414-1.416C13.85 14.735 12.992 15 12 15c-1.626 0-3-1.374-3-3s1.374-3 3-3c.993 0 1.851.265 2.293.707l1.414-1.414C14.582 7.168 12.901 7 12 7c-2.757 0-5 2.243-5 5s2.243 5 5 5"/></svg>
                جميع الحقوق محفوظة لمنصة <span class="fw-bold">علوم بلس </span> <span id="year"></span>
                |
                <span class="footer-sep">
                 <a target="_blank" href="http://sadeim.com"> تصميم وتطوير <span class="fw-bold">سديم</span></a>
                </span>
            </p>


                        <!-- <p class="text-dark-50 text-center">جميع حقوق <a href="/" class="text-dark fw-bold">منصة
                                علوم</a> محفوظة لدي <a href="http://sadeim.com/" class="text-dark fw-bold">شركة
                                سديم</a> </p> -->
                    </div>
                </div>
            </div>
        </footer>
    </main>


<script>
  document.getElementById("year").textContent = new Date().getFullYear();
</script>
    <!--begin::Javascript-->
    @include('frontend.layouts.scripts')
    <!--end::Javascript-->
    @yield('js')
    @include('frontend.layouts.modal')
</body>
<!--end::Body-->

</html>