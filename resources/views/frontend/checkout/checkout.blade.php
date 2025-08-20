@extends('frontend.layouts.master')

@section('content')
    <section class="contact-info mt-5">
        <div class="container">
            <div class="row">
                @foreach ($payment_ways as $payment_way)
                    <div class="col-12 col-md-6 col-lg-6">
                        <div class="contact-info-box text-center border-3 bg-white shadow-sm p-4">
                            <h3>{{ $payment_way->name }}</h3>
                            <p>{!! $payment_way->description !!}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="m-5 text-center">
                <button id="subscribe" class="btn btn-primary">اضغط
                    للاشتراك</button>
            </div>
        </div>
    </section>


    <div class="modal fade" id="payment_invoice_modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <form class="form" action="{{ route('checkout.payment_invoice') }}" method="POST"
                    id="payment_invoice_image_form">
                    @csrf
                    <input type="hidden" name="course_id" value="{{ $course_id }}">
                    {{-- <input type="hidden" name="subscription_id" value="{{ $subscription_id }}"> --}}

                    <div class="modal-header" id="kt_modal_update_user_header">
                        <h2 class="fw-bold" style="font-size:18px;">أرفق ايصال الدفع</h2>
                        <div class="btn btn-icon btn-sm btn-active-icon-primary" data-kt-users-modal-action="close">
                            <span class="svg-icon svg-icon-1">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                        transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                    <rect x="7.41422" y="6" width="16" height="2" rx="1"
                                        transform="rotate(45 7.41422 6)" fill="currentColor" />
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div class="modal-body py-10 px-lg-17">
                        <div class="d-flex flex-column scroll-y me-n7 pe-7">
                            <div id="kt_modal_update_user_user_info" class="collapse show">
                                <div class="fv-row mb-7">
                                    <label class="fs-6 fw-semibold mb-2">صورة الإيصال</label>
                                    <input type="file" class="form-control" name="image" />
                                    <span class="text-danger fw-bold validation" id="image_error"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="modal-footer flex-center">
                    <button type="reset" class="btn btn-light me-3 cancel">تجاهل</button>
                    <button class="btn btn-primary" id="submit_btn1">
                        <span class="indicator-label">حفظ</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('js')
    <script src="{{ asset('admin_assets/js/axios.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/toastr.min.js') }}"></script>
    <script>
        $('#subscribe').on('click', function() {
            $("#payment_invoice_modal").modal("show");
        });
        $('.cancel').on('click', function() {
            $("#payment_invoice_modal").modal("hide");
        });
    </script>
    <script>
        // $('#submit_btn1').on('click', function(e){
        //     e.preventDefault(); 
        //     let $this = $(e.currentTarget);
        //     const submitButton = $('#submit_btn1');
        //     const formjs = $('#payment_invoice_image_form');
        //     let action = formjs.attr('action'); 
        //     let formData = new FormData(formjs[0]);

        //     axios.post(`${action}` , formData).then(response => {
        //         $('.modal').modal('hide'); console.log(response.data);
        //         window.location.href = response.data.item;
        //     }).catch(err => {
        //         $('.validation').text('');
        //         $.each(err.response.data.errors, function (key, val) {
        //             $("#image_error").text(val[0]);
        //         });

        //     });
        // });
        $('#submit_btn1').on('click', function(e) {
            e.preventDefault();
            let $this = $(e.currentTarget);
            const submitButton = $('#submit_btn1');
            const formjs = $('#payment_invoice_image_form');
            let action = formjs.attr('action');
            let formData = new FormData(formjs[0]);

            axios.post(`${action}`, formData).then(response => { 
            (response.data)
                if(response.data.status){
                    $('.modal').modal('hide'); 
                    window.location.href = response.data.item;
                }else{
                    alert(response.data.message)
                }

            }).catch(err => { 
                $('.validation').text(''); // تنظيف رسائل الخطأ السابقة

                // إذا كان هناك رسالة عامة
                if (err.response && err.response.data && err.response.data.message) {
                    $("#image_error").text(err.response.data.message);
                }

                // إذا كانت هناك أخطاء تفصيلية
                if (err.response && err.response.data && err.response.data.errors) {
                    $.each(err.response.data.errors, function(key, val) {
                        $("#image_error").text(val[0]); // عرض أول خطأ لكل حقل
                    });
                }
            });
        });
    </script>
@endsection
