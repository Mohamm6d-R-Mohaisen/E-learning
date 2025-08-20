@extends('admin.layouts.master', ['is_active_parent' => 'courses','is_active'=> 'courses'])
@section('title')
    {{ __('admin.global.add_new_course') }}
@endsection
@section('content')
    <form id="kt_form" class="form row" data-kt-redirect="{{ route('admin.courses.index') }}"
            action="{{ isset($course) ? route('admin.courses.update' ,  $course->id) : route('admin.courses.store') }}">
        @csrf
        @isset($course)
            @method('PATCH')
        @endif

        <div class="page-content-header">
            <h2 class="table-title">{{ __('admin.global.add_new_course') }}</h2>
        </div>

        <div class="d-flex flex-column gap-5 col-lg-3 mb-7 ">
            <div class="card card-flush">
                <div class="card-header">
                    <div class="card-title ">
                        <h3>{{__('admin.form.status')}}</h3>
                    </div>
                    <div class="card-toolbar">
                        <label class="form-check form-switch form-check-custom form-check-solid">
                            <input type="hidden" name="status" value="0">
                            <input class="form-check-input btn is_active" style="margin: 0 auto;" type="checkbox"
                                name="status" @if(isset($course) && $course->status == 1) checked="checked" @endif value="1" >
                            <span class="form-check-label fw-bold text-muted"></span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="card card-flush">
                <div class="card-header card-header justify-content-center p-5">
                    <div class="card-toolbar">
                        <div class="image-input image-input-outline image-input-placeholder image-input-empty" data-kt-image-input="true">
                            <!--begin::Preview existing avatar-->
                            <div class="image-input-wrapper w-200px h-200px" style="background-image: url(@if(isset($course) && $course->image !== null) {{ asset($course->image) }} @else {{ asset('admin_assets/media/auth/bg9.jpg') }} @endif)"></div>
                            <!--end::Preview existing avatar-->
                            <!--begin::Edit-->
                            <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="tooltip" title="Change avatar">
                                <i class="bi bi-pencil-fill fs-7"></i>
                                <!--begin::Inputs-->
                                <input type="file" name="image" accept=".png, .jpg, .jpeg" />
                                {{-- <input type="hidden" name="avatar_remove" /> --}}
                                <!--end::Inputs-->
                            </label>
                            <!--end::Edit-->
                            <!--begin::Cancel-->
                            <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel avatar">
                                <i class="bi bi-x fs-2"></i>
                            </span>
                            <!--end::Cancel-->
                            <!--begin::Remove-->
                            <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove avatar">
                                <i class="bi bi-x fs-2"></i>
                            </span>
                            <!--end::Remove-->
                        </div>
                    </div>
                </div>
            </div>
            <div class="card card-flush ">
                <div class="salesTitle">
                    <h3>{{ __('admin.global.course_category') }}</h3>
                </div>
                <div class="card-body pt-0">
                    <select class="form-select mb-2" id="lc_select2_int" name="category_id"
                        data-placeholder="{{ isset($course) ? $course->category->name: __('admin.global.course_category') }}" data-allow-clear="true">
                        <option></option>
                        @foreach($categories as $category)
                            <option value="{{$category->id}}" @isset($course) {{ $course->category_id == $category->id ? 'selected' : '' }} @endisset>
                                {{ $category->translateOrAny('name') }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="card card-flush ">
                <div class="salesTitle">
                    <h3>{{ __('admin.global.instructor') }}</h3>
                </div>
                <div class="card-body pt-0">
                    <select class="form-select mb-2" id="i_select2_int" name="instructor_id"
                        data-placeholder="{{ isset($course) ? $course->instructor->name: __('admin.global.choose_instructor') }}" data-allow-clear="true">
                        <option></option>
                        @foreach ($instructors as $item)
                            <option value="{{ $item->id }}"
                                @if(isset($course) && $item->id == $course->instructor_id) selected @endif>{{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>


        <div class="d-flex flex-column flex-row-fluid gap-3 col-lg-9">
            <div class="d-flex flex-column gap-5">
                <div class="card card-flush generalDataTap">
                    <div class="salesTitle">
                        <h3>{{__('admin.global.name_and_description')}}</h3>
                    </div>
                    <div class="card-body pt-0">
                        {{-- <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x border-bottom fs-4 fw-semibold {{($lang == 'ar') ? '' : 'flex-row-reverse  justify-content-end'}}" role="tablist">
                            <li class="nav-item mx-3" role="presentation">
                                <a class="nav-link text-active-primary m-0 {{($lang == 'ar') ? 'active' : ''}} " data-bs-toggle="tab"
                                    href="#name_and_description_ar" aria-selected="true" role="tab">
                                    {{__('admin.form.arabic')}}
                                </a>
                            </li>
                            <li class="nav-item mx-3" role="presentation">
                                <a class="nav-link text-active-primary m-0 {{($lang == 'ar') ? '' : 'active'}}" data-bs-toggle="tab"
                                    href="#name_and_description_en" aria-selected="false" role="tab" tabindex="-1">
                                    {{__('admin.form.english')}}
                                </a>
                            </li>
                        </ul> --}}
                        <div class="tab-content mt-5" id="myTabContent">
                            <div class="tab-pane fade generalTap-pane {{($lang == 'ar') ? 'active show ar' : ''}}" id="name_and_description_ar"
                                role="tabpanel">
                                <div class="row">
                                    <div class="col-md-12 fv-row fv-plugins-icon-container ">
                                        <div class="mb-5 fv-row">
                                            <label class="required form-label">{{ __('admin.global.course_name') }}</label>
                                            <input type="text" name="name_ar" class="form-control mb-2 w-100"
                                                placeholder="{{ __('admin.global.course_name') }}"
                                                value="{{ isset($course) ? optional($course)->translate('ar')->name ?? '' : '' }}" />
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label class="form-label">{{ __('admin.global.course_description') }} </label>
                                    <textarea name="description_ar" id="summernote1">{{ isset($course) ? optional($course)->translate('ar')->description ?? '' : '' }}</textarea>
                                </div>
                                <div>
                                    <label class="form-label">{{ __('admin.global.course_result_description') }} </label>
                                    <textarea name="course_result_desc_ar" id="summernote2">{{ isset($course) ? optional($course)->translate('ar')->course_result_desc ?? '' : '' }}</textarea>
                                </div>
                            </div>
                            {{-- <div class="tab-pane fade arabic-tab {{($lang == 'ar') ? '' : 'active show en'}}" id="name_and_description_en" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-12 fv-row fv-plugins-icon-container ">
                                        <div class="mb-5 fv-row">
                                            <label class="required form-label">
                                                {{ __('admin.global.course_name') }}
                                            </label>
                                            <input type="text" name="name_en" id="name_en" class="form-control mb-2"
                                                placeholder="{{ __('admin.global.course_name') }}"
                                                value="{{ isset($course) ? optional($course)->translate('en')->name ?? '' : '' }}" />
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label class="form-label">{{ __('admin.global.course_description') }}</label>
                                    <textarea name="description_en" id="summernote1_en">{{ isset($course) ? optional($course)->translate('en')->description ?? '' : '' }}</textarea>
                                </div>
                                <div>
                                    <label class="form-label">{{ __('admin.global.course_result_description') }} </label>
                                    <textarea name="course_result_desc_en" id="summernote2_en">{{ isset($course) ? optional($course)->translate('en')->course_result_desc ?? '' : '' }}</textarea>
                                </div>
                            </div> --}}
                        </div>
                    </div>
                </div>
                <div class="card card-flush">
                    <div class="card-body">
                        <div class="new-user-form" id="new-user-form">
                            <div class="formContent">
                                <div class="row g-9 mb-7">
                                    <div class=" fv-row fv-plugins-icon-container">
                                        <label class="required fs-6 fw-semibold mb-2">{{ __('admin.form.duration') }}</label>
                                        <input class="form-control form-control-solid" placeholder="{{ __('admin.form.duration') }}" name="duration" value="{{ isset($course) ? $course->duration:'' }}">
                                    </div>
                                    <div class=" fv-row fv-plugins-icon-container">
                                        <label class="required fs-6 fw-semibold mb-2">{{ __('admin.form.introduction_video') }}</label>
                                        <input type="text" class="form-control form-control-solid" placeholder="انسخ عنوان الفيديو من الفيمو وألصقه هنا" value="{{ isset($course) ? $course->introduction_video:'' }}" name="introduction_video" >
                                    </div>
                                    <div class=" fv-row fv-plugins-icon-container">
                                        <label class="required fs-6 fw-semibold mb-2">{{ __('admin.global.university') }}</label>
                                        <select class="form-select mb-2" id="university_select2" name="university_id"
                                            data-placeholder="{{ isset($course) && isset($course->university) ? $course->university->translateOrAny('name'): __('admin.global.choose_university') }}" data-allow-clear="true">
                                            <option></option>
                                            @foreach ($universities as $university)
                                                <option value="{{ $university->id }}"
                                                    @if(isset($course) && $university->id == $course->university_id) selected @endif>{{ $university->translateOrAny('name') }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card card-flush">
                    <div class="card-body">
                        <div class="new-user-form">
                            <div class="formContent">
                                <div class="row g-9 mb-7">
                                    @if(isset($course) && $course->subscriptions->count() > 0)  
                                        @foreach ($course->subscriptions as $subscription)
                                            <div style="border: 1px solid #22222221;padding:30px;">
                                                <div class="mb-5 fv-row fv-plugins-icon-container">
                                                    <label class="required fs-6 fw-semibold mb-2">سعر {{ $subscription->name }}</label>
                                                    <input class="form-control form-control-solid"  placeholder="سعر {{ $subscription->name }}" name="subscriptions[{{ $subscription->id }}][price]" value="{{ isset($course) && isset($subscription->pivot->price) ? $subscription->pivot->price : '' }}">
                                                </div>
                                                <div class=" fv-row fv-plugins-icon-container">
                                                    <label class="required fs-6 fw-semibold mb-2">مميزات {{ $subscription->name }}</label>
                                                    <textarea rows="10"  class="form-control form-control-solid subscription-desc" name="subscriptions[{{ $subscription->id }}][description]" value="{{ isset($course) && isset($subscription->freature($course->id)->description) ? $subscription->freature($course->id)->description:'اكتب كل ميزة في سطر جديد' }}">{{ isset($course) && isset($subscription->freature($course->id)->description) ? $subscription->freature($course->id)->description:'' }}</textarea>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        @foreach ($subscriptions as $subscription)
                                            <div style="border: 1px solid #22222221;padding:30px;">
                                                <div class="mb-5 fv-row fv-plugins-icon-container">
                                                    <label class="required fs-6 fw-semibold mb-2">سعر {{ $subscription->name }}</label>
                                                    <input class="form-control form-control-solid"  placeholder="سعر {{ $subscription->name }}" name="subscriptions[{{ $subscription->id }}][price]" value="{{ isset($course) && isset($subscription->pivot->price) ? $subscription->pivot->price : '' }}">
                                                </div>
                                                <div class=" fv-row fv-plugins-icon-container">
                                                    <label class="required fs-6 fw-semibold mb-2">مميزات {{ $subscription->name }}</label>
                                                    <textarea rows="10"  class="form-control form-control-solid subscription-desc" name="subscriptions[{{ $subscription->id }}][description]" value="{{ isset($course) && isset($subscription->freature($course->id)->description) ? $subscription->freature($course->id)->description:'اكتب كل ميزة في سطر جديد' }}">{{ isset($course) && isset($subscription->freature($course->id)->description) ? $subscription->freature($course->id)->description:'' }}</textarea>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endisset
                                    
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
                            <a href="{{ route('admin.courses.index') }}" id="kt_ecommerce_add_product_cancel"
                                class="btn btn-light me-5 cancel">{{ __('admin.form.cancel') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
@push('scripts')
    <script src="{{ asset('admin_assets/js/dashboard/handleSubmitForm.js') }}"></script>
    <script src="{{ asset('admin_assets/js/image-input.js') }}"></script>
 

 

    <script>
        "use strict";

        // Class definition
        var KTAppContactEdit = function () {
            // Shared variables


            // Private functions
            const initForm = () => {
                // Select form
                const form = document.getElementById('kt_ecommerce_settings_general_form');

                if (!form) {
                    return;
                }

                // Dynamically create validation non-empty rule
                const requiredFields = form.querySelectorAll('.required');
                var detectedField;
                var validationFields = {
                    fields: {},

                    plugins: {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap5({
                            rowSelector: '.fv-row',
                            eleInvalidClass: '',
                            eleValidClass: ''
                        })
                    }
                }

                // Detect required fields
                requiredFields.forEach(el => {
                    const input = el.closest('.fv-row').querySelector('input');
                    if (input) {
                        detectedField = input;
                    }

                    const select = el.closest('.fv-row').querySelector('select');
                    if (select) {
                        detectedField = select;
                    }

                    // Add validation rule                
                    const name = detectedField.getAttribute('name');
                    validationFields.fields[name] = {
                        validators: {
                            notEmpty: {
                                message: el.innerText + ' is required'
                            }
                        }
                    }
                });

                // Init form validation rules. For more info check the FormValidation plugin's official documentation:https://formvalidation.io/
                var validator = FormValidation.formValidation(
                    form,
                    validationFields
                );

                // Submit button handler
                const submitButton = form.querySelector('[data-kt-contacts-type="submit"]');
                submitButton.addEventListener('click', function (e) {
                    // Prevent default button action
                    e.preventDefault();

                    // Validate form before submit
                    if (validator) {
                        validator.validate().then(function (status) {
                            console.log('validated!');

                            if (status == 'Valid') {
                                // Show loading indication
                                submitButton.setAttribute('data-kt-indicator', 'on');

                                // Disable button to avoid multiple click 
                                submitButton.disabled = true;

                                // Simulate form submission. For more info check the plugin's official documentation: https://sweetalert2.github.io/
                                setTimeout(function () {
                                    // Remove loading indication
                                    submitButton.removeAttribute('data-kt-indicator');

                                    // Enable button
                                    submitButton.disabled = false;

                                    // Show popup confirmation 
                                    Swal.fire({
                                        text: "Form has been successfully submitted!",
                                        icon: "success",
                                        buttonsStyling: false,
                                        confirmButtonText: "Ok, got it!",
                                        customClass: {
                                            confirmButton: "btn btn-primary"
                                        }
                                    });

                                    //form.submit(); // Submit form
                                }, 2000);
                            } else {
                                // Show popup error 
                                Swal.fire({
                                    text: "Oops! There are some error(s) detected.",
                                    icon: "error",
                                    buttonsStyling: false,
                                    confirmButtonText: "Ok, got it!",
                                    customClass: {
                                        confirmButton: "btn btn-primary"
                                    }
                                });
                            }
                        });
                    }
                });
            }

            // Init Select2 with flags
            const initSelect2Flags = () => {
                // Format options
                var optionFormat = function(item) {
                    if ( !item.id ) {
                        return item.text;
                    }

                    var span = document.createElement('span');
                    var template = '';

                    template += '<img src="' + item.element.getAttribute('data-kt-select2-country') + '" class="rounded-circle me-2" style="height:19px;" alt="image"/>';
                    template += item.text;

                    span.innerHTML = template;

                    return $(span);
                }

                // Init Select2 --- more info: https://select2.org/
                $('[data-kt-ecommerce-settings-type="select2_flags"]').select2({
                    placeholder: "Select a country",
                    minimumResultsForSearch: Infinity,
                    templateSelection: optionFormat,
                    templateResult: optionFormat
                });
            }

            // Public methods
            return {
                init: function () {

                    initForm();
                    initSelect2Flags();

                }
            };
        }();

        // On document ready
        KTUtil.onDOMContentLoaded(function () {
            KTAppContactEdit.init();
        });

    </script>

    <script>
        $('#summernote1').summernote({
            placeholder: '{{__('admin.global.type_your_text_here')}}',
            tabsize: 2,
            height: 120,
            lang: 'ar-AR',
            toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'clear']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video']],
            ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
        $('#summernote2').summernote({
            placeholder: '{{__('admin.global.type_your_text_here')}}',
            tabsize: 2,
            height: 120,
            lang: 'ar-AR',
            toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'clear']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video']],
            ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
        $('#summernote1_en').summernote({
            placeholder: '{{__('admin.global.type_your_text_here')}}',
            tabsize: 2,
            height: 120,
            lang: 'ar-AR',
            toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'clear']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video']],
            ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
        $('#summernote2_en').summernote({
            placeholder: '{{__('admin.global.type_your_text_here')}}',
            tabsize: 2,
            height: 120,
            lang: 'ar-AR',
            toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'clear']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video']],
            ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
        // $('.subscription-desc').summernote({
        //     placeholder: '{{__('admin.global.type_your_text_here')}}',
        //     tabsize: 2,
        //     height: 120,
        //     lang: 'ar-AR',
        //     toolbar: [
        //     ['style', ['style']],
        //     ['font', ['bold', 'underline', 'clear']],
        //     ['color', ['color']],
        //     ['para', ['ul', 'ol', 'paragraph']],
        //     ['table', ['table']],
        //     ['insert', ['link', 'picture', 'video']],
        //     ['view', ['fullscreen', 'codeview', 'help']]
        //     ]
        // });
    </script>
    <script>
        $(function () {
            $("#lc_select2_int").select2();
            $("#i_select2_int").select2();
            $("#university_select2").select2();
        });
    </script>
@endpush
