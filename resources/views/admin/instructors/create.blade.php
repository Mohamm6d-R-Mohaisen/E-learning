@extends('admin.layouts.master', ['is_active_parent' => 'user_management','is_active'=> 'instructors'])
@section('title')
    {{ __('admin.global.add_new_instructor') }}
@endsection
@section('content')
    <form id="kt_form" class="form row" data-kt-redirect="{{ route('admin.instructors.index') }}"
            action="{{ isset($instructor) ? route('admin.instructors.update' ,  $instructor->id) : route('admin.instructors.store') }}">
        @csrf
        @isset($instructor)
            @method('PATCH')
        @endif
        <div class="page-content-header">
            <h2 class="table-title">{{ __('admin.global.add_new_instructor') }}</h2>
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
                                name="status" @if(isset($instructor) && $instructor->status == 1) checked="checked" @endif value="1" >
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
                            <div class="image-input-wrapper w-200px h-200px" style="background-image: url(@if(isset($instructor) && $instructor->image !== null) {{ asset($instructor->image) }} @else {{ asset('admin_assets/media/auth/bg9.jpg') }} @endif)"></div>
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
                    <h3>{{ __('admin.global.category') }}</h3>
                </div>
                <div class="card-body pt-0">
                    <select class="form-select mb-2" id="select2_int" name="category_id"
                        data-placeholder="{{ isset($instructor) ? $instructor->category->name: __('admin.global.course_category') }}" data-allow-clear="true">
                        <option></option>
                        @foreach($categories as $category)
                            <option value="{{$category->id}}" @isset($instructor) {{ $instructor->category_id == $category->id ? 'selected' : '' }} @endisset>
                                {{ $category->translateOrAny('name') }}
                            </option>
                        @endforeach
                    </select>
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
                                    <div class="fv-row">
                                        <label class="fs-6 fw-semibold mb-2">
                                            <span class="required">{{ __('admin.form.name') }}</span>
                                        </label>
                                        <input type="text" class="form-control form-control-solid"
                                            placeholder="" name="name" value="{{ isset($instructor) ? $instructor->name:'' }}">
                                    </div> 
                                    <div class="fv-row">
                                        <label class="fs-6 fw-semibold mb-2">
                                            <span class="required">{{ __('admin.form.phone_code') }}</span>
                                        </label>
                                        <input type="text" class="form-control form-control-solid"
                                            placeholder="972" name="phone_code" value="{{ isset($instructor) ? $instructor->phone_code:'' }}">
                                    </div>
                                    <div class="fv-row">
                                        <label class="fs-6 fw-semibold mb-2">
                                            <span class="required">{{ __('admin.form.phone') }}</span>
                                        </label>
                                        <input type="text" class="form-control form-control-solid"
                                            placeholder="596123456" name="phone" value="{{ isset($instructor) ? $instructor->phone:'' }}">
                                    </div>
                                    <div class="fv-row">
                                        <label class="fs-6 fw-semibold mb-2">
                                            <span class="required">{{ __('admin.form.email') }}</span>
                                        </label>
                                        <input type="email" class="form-control form-control-solid"
                                            placeholder="" name="email" value="{{ isset($instructor) ? $instructor->email:'' }}">
                                    </div>
                                    <div class="fv-row">
                                        <label class="fs-6 fw-semibold mb-2">
                                            <span class="required">{{ __('admin.form.username') }}</span>
                                        </label>
                                        <input type="text" class="form-control form-control-solid"
                                            placeholder="" name="username" value="{{ isset($instructor) ? $instructor->username:'' }}">
                                    </div>
                                    <div class="fv-row">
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
                <div class="card card-flush generalDataTap">
                    <div class="salesTitle">
                        <h3>{{__('admin.global.description')}}</h3>
                    </div>
                    <div class="card-body pt-0">
                        <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x border-bottom fs-4 fw-semibold {{($lang == 'ar') ? '' : 'flex-row-reverse  justify-content-end'}}" role="tablist">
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
                        </ul>
                        <div class="tab-content mt-5" id="myTabContent">
                            <div class="tab-pane fade generalTap-pane {{($lang == 'ar') ? 'active show ar' : ''}}" id="name_and_description_ar"
                                role="tabpanel">
                                <div>
                                    <label class="form-label">{{ __('admin.global.description_ar') }} </label>
                                    <textarea name="description_ar" id="summernote">{{ isset($instructor) ? $instructor->description_ar : '' }}</textarea>
                                </div>
                            </div>
                            <div class="tab-pane fade arabic-tab {{($lang == 'ar') ? '' : 'active show en'}}" id="name_and_description_en" role="tabpanel">
                                <div>
                                    <label class="form-label">{{ __('admin.global.description_en') }}</label>
                                    <textarea name="description_en" id="summernote_en">{{ isset($instructor) ? $instructor->description_en : '' }}</textarea>
                                </div>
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
                    <a href="{{ route('admin.instructors.index') }}" id="kt_ecommerce_add_product_cancel"
                        class="btn btn-light me-5 cancel">{{ __('admin.form.cancel') }}</a>
                </div>
            </div>
        </div>
    </form>
@endsection
@push('scripts')
    <script src="{{ asset('admin_assets/js/dashboard/handleSubmitForm.js') }}"></script>
    <script>
        $('#summernote').summernote({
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
        $('#summernote_en').summernote({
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
                $("#select2_int").select2();
            });
        </script>
@endpush
