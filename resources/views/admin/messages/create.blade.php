@extends('admin.layouts.master', ['is_active_parent' => 'messages','is_active'=> 'messages'])
@section('title')
    {{ __('admin.global.send_message') }}
@endsection
@section('css')
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/toastr.min.css') }}">    
@endsection
@section('content')
    <form id="kt_form" class="form" data-kt-redirect="{{ route('admin.messages.index') }}"
            action="{{ route('admin.messages.send-bulk') }}">
        @csrf

        <div class="">
            <div class="page-content-header">
                <h2 class="table-title">ارسال رسالة</h2>
            </div>
            <div class="card card-flush">
                <div class="card-body">
                    <div class="new-user-form" id="new-user-form">
                        <div class="formContent">
                            <div class="row g-9 mb-7">
                                <div class="fv-row fv-plugins-icon-container">
                                    <label class="required fs-6 fw-semibold mb-2">{{ __('admin.global.course') }}</label>
                                    <select class="form-select mb-2" id="select2_course" name="course_id"
                                        data-placeholder="اختر دورة" data-allow-clear="true">
                                        <option></option>
                                        @foreach($courses as $course)
                                            <option value="{{$course->id}}">
                                                {{ $course->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div id="students_container" class="mt-4" style="display: none;">
                                    <label class="required fs-6 fw-semibold mb-2">{{ __('admin.global.students') }}</label>
                                    <div id="students_list" class="form-control form-control-solid p-4">
                                        <!-- Students will be loaded here via Ajax -->
                                    </div>
                                    <input type="hidden" name="student_ids" id="student_ids">
                                </div>

                                <div class="fv-row fv-plugins-icon-container">
                                    <label class="required fs-6 fw-semibold mb-2">الرسالة</label>
                                    <textarea class="form-control form-control-solid" rows="6" 
                                        placeholder="اكتب رسالة هنا" 
                                        name="message" required></textarea>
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
                            <span class="indicator-label">ارسال</span>
                            <span class="indicator-progress">{{ __('admin.admins.please_wait') }}
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                        </button>
                        <a href="{{ route('admin.messages.index') }}" id="kt_ecommerce_add_product_cancel"
                            class="btn btn-light me-5 cancel">{{ __('admin.form.cancel') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('frontend/assets/js/toastr.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('#select2_course').select2();

            $('#select2_course').on('change', function() {
                var courseId = $(this).val();
                if (courseId) {
                    $.ajax({
                        url: '{{ route("admin.messages.get-students") }}',
                        type: 'GET',
                        data: { course_id: courseId },
                        success: function(data) {
                            $('#students_container').show();
                            let html = '';
                            console.log(data);
                            
                            data.forEach(function(student) {
                                html += `
                                    <div class="form-check mb-3">
                                        <input class="form-check-input student-checkbox" 
                                            type="checkbox" 
                                            value="${student.id}" 
                                            id="student_${student.id}">
                                        <label class="form-check-label" for="student_${student.id}">
                                            ${student.first_name} ${student.last_name} (+${student.phone_code} ${student.phone})
                                        </label>
                                    </div>
                                `;
                            });
                            $('#students_list').html(html);
                        }
                    });
                } else {
                    $('#students_container').hide();
                    $('#students_list').empty();
                }
            });

            $(document).on('change', '.student-checkbox', function() {
                let selectedIds = [];
                $('.student-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });
                $('#student_ids').val(selectedIds.join(','));
            });

            // استبدال Toast بـ alert عادي
            $('#kt_form').on('submit', function(e) {
                e.preventDefault();
                let form = $(this);
                
                if(confirm('هل أنت متأكد من إرسال الرسائل إلى الطلاب المحددين؟')) {
                    let formData = new FormData(form[0]);
                    
                    $('#kt_submit').attr('disabled', true);
                    $('#kt_submit .indicator-label').hide();
                    $('#kt_submit .indicator-progress').show();

                    $.ajax({
                        url: form.attr('action'),
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            alert('تم إرسال الرسائل بنجاح');
                            window.location.href = form.data('kt-redirect');
                        },
                        error: function(xhr) {
                            alert('حدث خطأ أثناء الإرسال');
                        },
                        complete: function() {
                            $('#kt_submit').attr('disabled', false);
                            $('#kt_submit .indicator-label').show();
                            $('#kt_submit .indicator-progress').hide();
                        }
                    });
                }
            });
        });
    </script>
@endpush