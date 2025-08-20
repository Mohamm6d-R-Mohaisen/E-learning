@extends('admin.layouts.master', ['is_active_parent' => 'user_management','is_active'=> 'students'])
@section('title')
    {{ __('admin.global.add_new_student') }}
@endsection
@section('content')
    <form id="kt_form" class="form" data-kt-redirect="{{ route('admin.students.index') }}"
            action="{{ isset($student) ? route('admin.students.update', $student->id) : route('admin.students.store') }}">
        @csrf
        @isset($student)
            @method('PATCH')
        @endif

        <div class="">
            <div class="page-content-header">
                <h2 class="table-title">{{ __('admin.global.add_new_student') }}</h2>
            </div>
            <div class="card card-flush">
                <div class="card-body">
                    <div class="new-user-form" id="new-user-form">
                        <div class="formContent">
                            <div class="row g-9 mb-7">
                                <div class="fv-row col-md-6">
                                    <label class="fs-6 fw-semibold mb-2">
                                        <span class="required">{{ __('admin.form.first_name') }}</span>
                                    </label>
                                    <input type="text" class="form-control form-control-solid"
                                        placeholder="" name="first_name" value="{{ isset($student) ? $student->first_name : '' }}">
                                </div> 
                                <div class="fv-row col-md-6">
                                    <label class="fs-6 fw-semibold mb-2">
                                        <span class="required">{{ __('admin.form.last_name') }}</span>
                                    </label>
                                    <input type="text" class="form-control form-control-solid"
                                        placeholder="" name="last_name" value="{{ isset($student) ? $student->last_name : '' }}">
                                </div> 
                            </div>
                            <!-- Phone Row: رمز الجوال ورقم الجوال في نفس السطر -->
                            <div class="row g-9 mb-7">
                                
                                <div class="fv-row col-md-12">
                                    <label class="fs-6 fw-semibold mb-2">
                                        <span class="required">{{ __('admin.form.phone') }}</span>
                                    </label>
                                    <input type="text" class="fade" id="phone_code"
                                          name="phone_code" value="{{ isset($student) ? $student->phone_code : '' }}" readonly>
                                    <input type="tel" class="form-control form-control-solid" id="phone"
                                        placeholder="596123456" name="phone" value="{{ isset($student) ? $student->phone : '' }}">
                                </div>
                            </div>
                            <div class="row g-9 mb-7">
                                <div class="fv-row col-md-6">
                                    <label class="fs-6 fw-semibold mb-2">
                                        <span class="required">{{ __('admin.form.email') }}</span>
                                    </label>
                                    <input type="email" class="form-control form-control-solid"
                                        placeholder="" name="email" value="{{ isset($student) ? $student->email : '' }}">
                                </div>
                                <div class="fv-row col-md-6">
                                    <label class="fs-6 fw-semibold mb-2">
                                        <span class="required">{{ __('admin.form.password') }}</span>
                                    </label>
                                    <input type="text" class="form-control form-control-solid"
                                        placeholder="" name="password" value="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="page-buttuns mt-5">
                <div class="row justify-content-between">
                    <div class="d-flex justify-content-end right">
                        <button type="submit" id="kt_submit" class="btn btn-primary">
                            <span class="indicator-label">{{ __('admin.form.save') }}</span>
                            <span class="indicator-progress">{{ __('admin.form.please_wait') }}
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                        </button>
                        <a href="{{ route('admin.students.index') }}" id="kt_ecommerce_add_product_cancel"
                            class="btn btn-light me-5 cancel">{{ __('admin.form.cancel') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
    @if(isset($student) && $student->exists)
    <div class="card mt-10">
        <div class="card-header">
            <h3 class="card-title">{{ __('admin.global.courses') }}</h3>
        </div>
        <div class="card-body">
            @if ($student->orders->isNotEmpty())
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>{{ __('admin.global.course_name') }}</th>
                            <th>{{ __('admin.global.status') }}</th>
                            <th>{{ __('admin.global.amount_paid') }}</th>
                            <th>{{ __('admin.global.remain') }}</th>
                            <th>{{ __('admin.global.total') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($student->orders as $order)
                            @if ($order->course)
                                <tr>
                                    <td>{{ $order->course->name }}</td>
                                    <td>{{ $order->status }} </td>  
                                   <td>{{ $order->amount_paid }} </td>
                                    <td>{{ $order->remain }} </td>
                                    <td>{{ $order->total }} </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted">{{ __('admin.global.no_courses_found') }}</p>
            @endif
        </div>
    </div>
    <div class="card mt-10">
        <div class="card-header">
            <h3 class="card-title">{{ __('admin.global.invoices') }}</h3>
        </div>
        <div class="card-body">
            @if ($student->orders->isNotEmpty())
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>{{ __('admin.global.course_name') }}</th>
                           
                            <th>{{ __('admin.global.amount') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($student->orders as $order)
                            @foreach ($order->invoices as $invoice)
                                <tr>
                                    <!-- اسم الكورس -->
                                    <td>
                                        {{ optional($order->course)->name ?? __('admin.global.no_course') }}
                                    </td>

                                    <!-- المبلغ -->
                                    <td>
                                        {{ $invoice->amount }}
                                    </td>
                                    
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted">{{ __('admin.global.no_invoices_found') }}</p>
            @endif
        </div>
    </div>
@endif

@endsection

@push('styles')
    <!-- intl-tel-input CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.css" integrity="sha512-H9j+XLVjDv6wSQCEW6pUvBy05BZHDHs2OCcJkQZp/8iHVQscn6pyM+2iLyvFxX9T2Uw7+YzPQuw+YUXwKJ5m0A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
@endpush

@push('scripts')
    <!-- intl-tel-input JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"   crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="{{ asset('admin_assets/js/dashboard/handleSubmitForm.js') }}"></script>
    <script>
        // تهيئة intl-tel-input على حقل الهاتف
        var phoneInput = document.querySelector("#phone");
        var iti = window.intlTelInput(phoneInput, {
            separateDialCode: false, // إذا أردت دمج رمز الدولة داخل الحقل
            initialCountry: "auto",
            initialCountry: "sa",
             
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js" // تحميل ملف utils.js
        });

        // عند تغيير رقم الهاتف، يتم تحديث حقل رمز الهاتف
        phoneInput.addEventListener("countrychange", function() {
            var dialCode = iti.getSelectedCountryData().dialCode;
            document.querySelector("#phone_code").value = dialCode;
        });
        // في حالة تحميل الصفحة وتوجد قيمة مسبقة
        document.addEventListener("DOMContentLoaded", function() {
            var dialCode = iti.getSelectedCountryData().dialCode;
            document.querySelector("#phone_code").value = dialCode;
        });
    </script>
@endpush
