<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oloom Plus</title>
    <meta http-equiv="refresh" content="{{ config('session.lifetime') * 60 }}">
    <link rel="shortcut icon" href="{{ asset('frontend/assets/images/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/lib/swiper/swiper-bundle.min.css')}}" />
    <link rel="stylesheet" href="{{ asset('frontend/assets/lib/font-awesome/css/all.css')}}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/lib/animate/aos.css')}}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/lib/bootstrap/css/bootstrap.rtl.min.css')}}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/index.css')}}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/page.css')}}">
    @yield('css')
</head>