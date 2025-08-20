@extends('admin.layouts.master', ['is_active_parent' => 'orders','is_active'=> 'orders'])
@section('title')
    {{ __('admin.global.add_new_order') }}
@endsection
@section('content')
    <form id="kt_form" class="form" data-kt-redirect="{{ route('admin.orders.index') }}"
            action="{{ isset($order) ? route('admin.orders.update' ,  $order->id) : route('admin.orders.store') }}">
        @csrf
        @isset($order)
            @method('PATCH')
        @endif

        <div class="">
            <div class="page-content-header">
                <h2 class="table-title">{{ __('admin.global.add_new_order') }}</h2>
            </div>
            <div class="card card-flush">
                <div class="card-body">
                    <div class="new-user-form" id="new-user-form">
                        <div class="formContent">
                            <div class="row g-9 mb-7">
                                <div class=" fv-row fv-plugins-icon-container">
                                    <label class="required fs-6 fw-semibold mb-2">{{ __('admin.global.student') }}</label>
                                    <select class="form-select mb-2" id="select2_student" name="student_id"
                                        data-placeholder="{{ isset($order) ? $order->student->full_name: __('admin.global.student') }}" data-allow-clear="true">
                                        <option></option>
                                        @foreach($students as $student)
                                            <option value="{{$student->id}}" @isset($order) {{ $order->student_id == $student->id ? 'selected' : '' }} @endisset>
                                                {{ $student->full_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class=" fv-row fv-plugins-icon-container">
                                    <label class="required fs-6 fw-semibold mb-2">{{ __('admin.global.course') }}</label>
                                    <select class="form-select mb-2" id="select2_course" name="course_id"
                                        data-placeholder="{{ isset($order) ? $order->course->name: __('admin.global.course') }}" data-allow-clear="true">
                                        <option></option>
                                        @foreach($courses as $course)
                                            <option value="{{$course->id}}" @isset($order) {{ $order->course_id == $course->id ? 'selected' : '' }} @endisset>
                                                {{ $course->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class=" fv-row fv-plugins-icon-container">
                                    <label class="required fs-6 fw-semibold mb-2">{{ __('admin.global.subscription') }}</label>
                                    <select class="form-select mb-2" id="select2_subscription" name="subscription_id"
                                        data-placeholder="{{ isset($order) ? $order->subscription->name: __('admin.global.subscription') }}" data-allow-clear="true">
                                        <option></option>
                                        @foreach($subscriptions as $subscription)
                                            <option value="{{$subscription->id}}" @isset($order) {{ $order->subscription_id == $subscription->id ? 'selected' : '' }} @endisset>
                                                {{ $subscription->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class=" fv-row fv-plugins-icon-container">
                                    <label class="required fs-6 fw-semibold mb-2">{{ __('admin.global.paided_amount') }}</label>
                                    <input class="form-control form-control-solid" placeholder="{{ __('admin.global.paided_amount') }}" name="amount" value="{{ isset($order) ? $order->amount:'' }}">
                                </div>
                                {{-- <div class=" fv-row fv-plugins-icon-container">
                                    <label class="required fs-6 fw-semibold mb-2">{{ __('admin.global.payment_status') }}</label>
                                    <select class="form-select mb-2" id="select2_payment_status" name="status"
                                        data-placeholder="{{ isset($order) ? $course->name: __('admin.global.payment_status') }}" data-allow-clear="true">
                                        <option></option>
                                        <option value="{{ isset($order) ? $order->payment_status:'refused' }}" @isset($order) {{ $order->payment_status == 'refused' ? 'selected' : '' }} @endisset>مرفوض</option>
                                        <option value="{{ isset($order) ? $order->payment_status:'paided' }}" @isset($order) {{ $order->payment_status == 'paided' ? 'selected' : '' }} @endisset>مدفوع</option>
                                        <option value="{{ isset($order) ? $order->payment_status:'partial_paided' }}" @isset($order) {{ $order->payment_status == 'partial_paided' ? 'selected' : '' }} @endisset>مدفوع جزئي</option>
                                        <option value="{{ isset($order) ? $order->payment_status:'pending' }}" @isset($order) {{ $order->payment_status == 'pending' ? 'selected' : '' }} @endisset>في انتظار الدفع</option>
                                    </select>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="page-buttuns mt-5">
                <div class="row justify-content-between">
                    <div class="d-flex justify-content-end right">
                        <button type="submit" id="kt_submit" class="btn btn-primary">
                            <span class="indicator-label">{{ __('admin.admins.save') }}</span>
                            <span class="indicator-progress">{{ __('admin.admins.please_wait') }}
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                        </button>
                        <a href="{{ route('admin.orders.index') }}" id="kt_ecommerce_add_product_cancel"
                            class="btn btn-light me-5 cancel">{{ __('admin.form.cancel') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
@push('scripts')
    <script src="{{ asset('admin_assets/js/dashboard/handleSubmitForm.js') }}"></script>
    <script>
        $(function () {
            $("#select2_student").select2();
            $("#select2_course").select2();
            $("#select2_subscription").select2();
            $("#select2_payment_status").select2();
        });
    </script>
@endpush
