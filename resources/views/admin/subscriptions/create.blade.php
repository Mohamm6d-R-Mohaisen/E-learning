@extends('admin.layouts.master', ['is_active_parent' => 'subscriptions','is_active'=> 'subscriptions'])
@section('title')
    {{ __('admin.global.edit_subscription') }}
@endsection
@section('content')
    <form id="kt_form" class="form row" data-kt-redirect="{{ route('admin.subscriptions.index') }}"
            action="{{ isset($subscription) ? route('admin.subscriptions.update' ,  $subscription->id) : route('admin.subscriptions.store') }}">
        @csrf
        @isset($subscription)
            @method('PATCH')
        @endif

        <div class="page-content-header">
            <h2 class="table-title">{{ __('admin.global.edit_subscription') }}</h2>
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
                                name="status" @if(isset($subscription) && $subscription->status == 1) checked="checked" @endif value="1" >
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
                            <div class="image-input-wrapper w-200px h-200px" style="background-image: url(@if(isset($subscription) && $subscription->tag_image !== null) {{ asset($subscription->tag_image) }} @else {{ asset('admin_assets/media/auth/bg9.jpg') }} @endif)"></div>
                            <!--end::Preview existing avatar-->
                            <!--begin::Edit-->
                            <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="tooltip" title="Change avatar">
                                <i class="bi bi-pencil-fill fs-7"></i>
                                <!--begin::Inputs-->
                                <input type="file" name="tag_image" accept=".png, .jpg, .jpeg" />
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
        </div>

        <div class="d-flex flex-column flex-row-fluid gap-3 col-lg-9">
            <div class="d-flex flex-column gap-5">
                <div class="card card-flush">
                    <div class="card-body">
                        <div class="new-user-form" id="new-user-form">
                            <div class="formContent">
                                <div class="row g-9 mb-7">
                                    <div class=" fv-row fv-plugins-icon-container">
                                        <label class="required fs-6 fw-semibold mb-2">{{ __('admin.form.name') }}</label>
                                        <input class="form-control form-control-solid"  placeholder="{{ __('admin.form.name') }}" name="name_ar" value="{{ isset($subscription) ? $subscription->translate('ar')->name:'' }}">
                                    </div>
                                </div>
                                <div class="row g-9 mb-7">
                                    <div class=" fv-row fv-plugins-icon-container">
                                        <label class="required fs-6 fw-semibold mb-2">{{ __('admin.global.code') }}</label>
                                        <input class="form-control form-control-solid"  placeholder="{{ __('admin.global.code') }}" name="code" value="{{ isset($subscription) ? $subscription->code:'' }}">
                                    </div>
                                </div>
                                <div class="row g-9 mb-7">
                                    <div class=" fv-row fv-plugins-icon-container">
                                        <label class="required fs-6 fw-semibold mb-2">{{ __('admin.global.payments_number') }}</label>
                                        <input class="form-control form-control-solid"  placeholder="{{ __('admin.global.payments_number') }}" name="payments_number" value="{{ isset($subscription) ? $subscription->payments_number:'' }}">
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
                                <span class="indicator-label">{{ __('admin.admins.save') }}</span>
                                <span class="indicator-progress">{{ __('admin.admins.please_wait') }}
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                </span>
                            </button>
                            <a href="{{ route('admin.subscriptions.index') }}" id="kt_ecommerce_add_product_cancel"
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
    </script>
    <script>
        $(function () {
            $("#lc_select2_int").select2();
            $("#i_select2_int").select2();
        });
    </script>
@endpush
