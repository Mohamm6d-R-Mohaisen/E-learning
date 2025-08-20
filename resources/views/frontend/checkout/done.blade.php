@extends('frontend.layouts.master')

@section('content')
    <section class="contact-info mt-5">
        <div class="container">
            <div class="row justify-content-center">
                <img src="{{ asset('frontend/assets/images/success.png') }}" alt="" style="width: 100px">
            </div>
            <div class="row justify-content-center pt-3" style="font-weight: bold;">
              تم الاشتراك بنجاح 
            </div>
            <div class="row justify-content-center">
                سيتم تفعيل الدورة لك عند التأكد من عملية الدفع
              </div>
        </div>
    </section>
@endsection
