@extends('admin.layouts.master', ['is_active_parent' => 'lessons', 'is_active' => 'lessons'])
@section('title')
    {{ __('admin.global.add_new_lesson') }}
@endsection
@section('content')
    <form id="kt_form" class="form row d-flex flex-column flex-lg-row addForm" data-kt-redirect="{{ route('admin.lessons.index') }}" enctype="multipart/form-data"
        action="{{ isset($lesson) ? route('admin.lessons.update', $lesson->id) : route('admin.lessons.store') }}">
        @csrf
        @isset($lesson)
            @method('PATCH')
        @endif

        <div class="page-content-header">
            <h2 class="table-title">{{ __('admin.global.add_new_lesson') }}</h2>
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
                                name="status" @if(isset($lesson) && $lesson->status == 1) checked="checked" @endif value="1" >
                            <span class="form-check-label fw-bold text-muted"></span>
                        </label>
                    </div>
                </div>
            </div>
    
            <div class="card card-flush">
                <div class="card-header">
                    <div class="card-title ">
                        <h3>{{__('admin.global.is_free')}}</h3>
                    </div>
                    <div class="card-toolbar">
                        <label class="form-check form-switch form-check-custom form-check-solid">
                            <input type="hidden" name="is_free" value="0">
                            <input class="form-check-input btn is_active" style="margin: 0 auto;" type="checkbox"
                                name="is_free" value="1" checked="checked">
                            <span class="form-check-label fw-bold text-muted"></span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="card card-flush ">
                <div class="salesTitle">
                    <h3>{{ __('admin.global.lesson_course') }}</h3>
                </div>
                <div class="card-body pt-0">
                    <select class="form-select mb-2 select2_int" id="select2_int" name="course_id"
                        data-placeholder="{{__('admin.form.select_an_option')}}" data-allow-clear="true">
                        <option></option>
                        @foreach($courses as $course)
                            <option value="{{$course->id}}" @isset($lesson) {{ $lesson->course_id == $course->id ? 'selected' : '' }} @endisset>
                                {{$course->translateOrAny('name')}}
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
                                            <label class="required form-label">{{ __('admin.global.lesson_name') }}</label>
                                            <input type="text" name="name_ar" class="form-control mb-2 w-100"
                                                placeholder="{{ __('admin.global.lesson_name') }}"
                                                value="{{ isset($lesson) ? $lesson->translate('ar')->name : '' }}" />
                                        </div>
                                    </div>
                                </div>
                                {{-- <div>
                                    <label class="form-label">{{ __('admin.global.lesson_description') }} </label>
                                    <textarea name="description_ar" id="summernote">{{ isset($lesson) ? $lesson->translate('ar')->description : '' }}</textarea>
                                </div> --}}
                            </div>
                            {{-- <div class="tab-pane fade arabic-tab {{($lang == 'ar') ? '' : 'active show en'}}" id="name_and_description_en" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-12 fv-row fv-plugins-icon-container ">
                                        <div class="mb-5 fv-row">
                                            <label class="required form-label">
                                                {{ __('admin.global.lesson_name') }}
                                            </label>
                                            <input type="text" name="name_en" id="name_en" class="form-control mb-2"
                                                placeholder="{{ __('admin.global.lesson_name') }}"
                                                value="{{ isset($lesson) ? $lesson->translate('en')->name : '' }}" />
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label class="form-label">{{ __('admin.global.lesson_description') }}</label>
                                    <textarea name="description_en" id="summernote_en">{{ isset($lesson) ? $lesson->translate('en')->description : '' }}</textarea>
                                </div>
                            </div> --}}
                        </div>
                    </div>
                </div>

                <div class="card card-flush mt-4">
                    <div class="card-body">
                        <div class="new-user-form" id="new-user-form">
                            <div class="formContent">
                                <div class="row g-9 mb-7">
                                        
 
                                    
                                        
                                    @if(isset($lesson))
                                        <div class=" fv-row fv-plugins-icon-container">
                                            <label class="required fs-6 fw-semibold mb-2">{{ __('admin.global.lesson_position') }}</label>
                                            <input class="form-control form-control-solid" placeholder="{{ $lesson->id }}" name="position"
                                                value="{{ $lesson->id }}">
                                        </div>
                                    @endif
                                    
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class="fs-6 fw-semibold mb-2">
                                            <span class="required">{{ __('admin.global.lesson_chapter') }}</span>
                                        </label>
                                        <select class="form-select mb-8" data-control="select2"
                                            data-placeholder="{{ isset($lesson) ? $lesson->chapter : __('admin.global.choose_lesson_chapter') }}"
                                            name="chapter">
                                            <option></option>
                                            <option value="1" @if (isset($lesson) && $lesson->chapter == 1) selected @endif>1</option>
                                            <option value="2" @if (isset($lesson) && $lesson->chapter == 2) selected @endif>2</option>
                                            <option value="3" @if (isset($lesson) && $lesson->chapter == 3) selected @endif>3</option>
                                            <option value="4" @if (isset($lesson) && $lesson->chapter == 4) selected @endif>4</option>
                                            <option value="5" @if (isset($lesson) && $lesson->chapter == 5) selected @endif>5</option>
                                            <option value="6" @if (isset($lesson) && $lesson->chapter == 6) selected @endif>6</option>
                                            <option value="7" @if (isset($lesson) && $lesson->chapter == 7) selected @endif>7</option>
                                            <option value="8" @if (isset($lesson) && $lesson->chapter == 8) selected @endif>8</option>
                                            <option value="9" @if (isset($lesson) && $lesson->chapter == 9) selected @endif>9</option>
                                            <option value="10" @if (isset($lesson) && $lesson->chapter == 10) selected @endif>10</option>
                                            <option value="11" @if (isset($lesson) && $lesson->chapter == 11) selected @endif>11</option>
                                            <option value="12" @if (isset($lesson) && $lesson->chapter == 12) selected @endif>12</option>
                                            <option value="13" @if (isset($lesson) && $lesson->chapter == 13) selected @endif>13</option>
                                            <option value="14" @if (isset($lesson) && $lesson->chapter == 14) selected @endif>14</option>
                                            <option value="15" @if (isset($lesson) && $lesson->chapter == 15) selected @endif>15</option>
                                        </select>
                                    </div>
                                    <div class=" fv-row fv-plugins-icon-container mt-0">
                                        <label class="required fs-6 fw-semibold mb-2">{{ __('admin.global.video') }}</label>
                                        <input class="form-control form-control-solid" name="video"
                                            placeholder="انسخ عنوان الفيديو من الفيمو وألصقه هنا"
                                            value="{{ isset($lesson) ? $lesson->video : '' }}">
                                    </div>
                                    <label class="fs-6 fw-semibold mb-2">
                                        <span class=" ">أرفق ملفات أو ملحقات خاصة بالدرس</span>
                                    </label>
                                    <div class="dropzone" id="add_media" style="margin-top: 0;s">
                                        <!--begin::Message-->
                                        <div class="dz-message needsclick">
                                            <!--begin::Icon-->
                                            <i class="bi bi-file-earmark-arrow-up text-primary fs-3x"></i>
                                            <!--end::Icon-->
                                            <!--begin::Info-->
                                            <div class="ms-4">
                                                <h3 class="fs-5 fw-bold text-gray-900 mb-1">أرفق ملفات أو ملحقات خاصة بالدرس
                                                </h3>
                                                {{-- <span class="fs-7 fw-semibold text-gray-400">Upload up to 10 files</span> --}}
                                            </div>
                                            <!--end::Info-->
                                        </div>
                                    </div>
        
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
                        <span class="indicator-label">{{ __('admin.admins.save') }}</span>
                        <span class="indicator-progress">{{ __('admin.admins.please_wait') }}
                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                        </span>
                    </button>
                    <a href="{{ route('admin.lessons.index') }}" id="kt_ecommerce_add_product_cancel"
                        class="btn btn-light me-5 cancel">{{ __('admin.form.cancel') }}</a>
                </div>
            </div>
        </div>
        </form>
    @endsection
    @push('scripts')
        <script src="{{ asset('admin_assets/js/dashboard/handleSubmitForm.js') }}"></script>
        <script>
            $(function () {
                $(".select2_int").select2();
            });
        </script>
 
        <script>
            var myDropzone = new Dropzone("#add_media", {
                url: "{{ route('admin.media.store') }}", // Set the url for your upload script location
                paramName: "file", // The name that will be used to transfer the file
                maxFiles: 10,
                maxFilesize: 10, // MB
                addRemoveLinks: true 
                 
            });
            myDropzone.on('sending', function(file, xhr, filedata) {
                filedata.append("_token", "{{ csrf_token() }}", )
            });
            myDropzone.on("success", function(file, response) {
                $(file.previewElement).append($(
                    '<input type="hidden" name="file[]"  class="media-ids dz-media-id" value="' + response.data + '">'));
            });
        </script>
        <script>
            myDropzone.on("removedfile", function(file) {
                let filename = file.upload.filename;
                let url = "{{ route('admin.media.destroy', ['filename']) }}";
                $.ajax({
                    type: "POST",
                    url: url.replace('filename', filename),
                    data: {
                        filename: filename,
                        _token: "{{ csrf_token() }}",
                    },
                    success: function(response) {
                        if (response) {}
                    }
                });
            });
        </script>

        @if(isset($lesson))
            @foreach ($lesson->file as $attach)
                <?php $path = asset(file_url($attach->file_name)); ?>
                <script>
                    $("document").ready(() => {
                        var path = "{{ $path }}";
                        var file = new File([path], "{{ $attach->file_name }}", {
                            type: "{{ $attach->mime_type }}"
                        })
                        file['upload'] = {
                            bytesSent: 0,
                            filename: "{{ $attach->file_name }}",
                            progress: 0,
                            uuid: "{{ md5($attach->id) }}",
                        };
                        myDropzone.emit("addedfile", file, path);
                        myDropzone.emit("thumbnail", file, path);
                        // myDropzone.files.push(file);
                    });
                </script>
            @endforeach
        @endif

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
    @endpush
