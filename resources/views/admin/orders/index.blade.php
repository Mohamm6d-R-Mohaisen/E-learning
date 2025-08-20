@extends('admin.layouts.master', ['is_active_parent' => 'orders', 'is_active' => 'orders'])
@section('title')
    {{ __('admin.global.orders') }}
@endsection
@section('content')
    <div class="content d-flex flex-column flex-column-fluid customerView" id="kt_content">
        <!--begin::Post-->
        <div class="post d-flex flex-column-fluid chartAccount customView" id="kt_post">
            <!--begin::Container-->
            <div id="kt_content_container" class="container-xxl accountTable">
                <!--begin::Main column-->
                <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">
                    <div class="page-content-header">
                        <div class="row justify-content-between">
                            <div class="col-3 col-sm-12 col-md-3 col-lg-3">
                                <h2 class="table-title">{{ __('admin.global.orders') }}</h2>

                            </div>
                            <div class="col-8 col-sm-12 col-md-9 col-lg-9">
                                <div class="card-toolbar flex-row-fluid d-flex justify-content-end gap-5">
                                    <!--Trash orders start-->
                                    <a class="btn btn-secondary" href="{{ route('admin.orders.trash') }}">
                                        الطلبات المحذوفة
                                        <span class="svg-icon svg-icon-2">
                                            <i class="fas fa-trash"></i>
                                        </span>
                                    </a>
                                    <!--Add new user start-->
                                    <a class="btn btn-primary" href="{{ route('admin.orders.create') }}">
                                        {{ __('admin.global.add_new_order') }}
                                        <span class="svg-icon svg-icon-2">
                                            +
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!----------------------------------------Tabs Start---------------------------->
                    <div class="card card-flush">
                        <!--begin::Card header-->
                        <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                            <!--begin::Card title-->
                            <div class="card-title" id="search_section">
                                <!--begin::Search-->
                                <div class="d-flex align-items-center position-relative my-1">
                                    <!--begin::Svg Icon | path: icons/duotune/general/gen021.svg-->
                                    <span class="svg-icon svg-icon-1 position-absolute ms-4">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2"
                                                rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor">
                                            </rect>
                                            <path
                                                d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z"
                                                fill="currentColor"></path>
                                        </svg>
                                    </span>
                                    <!--end::Svg Icon-->
                                    <input type="text" class="form-control form-control-solid w-250px ps-14"
                                        id="search" placeholder="{{ __('admin.form.search') }}"
                                        data-kt-docs-table-filter="search">
                                </div>
                                <div class="ms-6 my-1">
                                    <select id="kt_filter_course" data-control="select2" data-hide-search="true"
                                        class="w-125px form-select form-select-solid form-select-sm">
                                        <option value="all" selected="selected">كل الدورات</option>
                                        @foreach ($courses as $course)
                                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="ms-6 my-1">
                                    <select id="kt_filter_status" data-control="select2" data-hide-search="true"
                                        class="w-125px form-select form-select-solid form-select-sm">
                                        <option value="all" selected="selected">كل الحالات</option>
                                        @foreach ($status_types as $status_type)
                                            <option value="{{ $status_type }}">{{ __('admin.global.' . $status_type) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                            <div id="invoice-amount-section" style="display: none;width: 100%;">
                                <div class="row">
                                    <div class="col-md-7">
                                        <input type="button" class="btn btn-danger me-3" value="حذف" name="" data-route="{{ route('admin.orders.bulk_destroy') }}" id="remove_selected">
                                    </div>
                                    <div class="col-md-5" style="display: inline-flex;justify-content: end;">
                                        <input type="text" class="form-control w-250px mx-3" name="" placeholder="قيمة الفاتورة المراد ارسالها" id="invoice_amount">
                                        <input type="button" class="btn btn-warning me-3" value="إرسال" name="" data-route="{{ route('admin.orders.bulk_invoice_reminder') }}" id="send_invoice_to_selected">
                                    </div>
                                </div>
                            </div>
                            <!--end::Card title-->
                        </div>
                        <!--end::Card header-->
                        <!--begin::Card body-->
                        <div class="card-body pt-0">
                            <!--begin::Table-->
                            <div id="kt_ecommerce_sales_table_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                <div class="table-responsive">
                                    <table class="table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer"
                                        id="oc_datatable">
                                        <!--begin::Table head-->
                                        <thead>
                                            <!--begin::Table row-->
                                            <tr
                                                class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0 text-center">
                                                <th>
                                                    <div
                                                        class="form-check form-check-sm form-check-custom form-check-solid">
                                                        <input class="checkbox form-check-input check-all" type="checkbox">
                                                    </div>
                                                </th>
                                                <th>{{ __('admin.global.course') }}</th>
                                                <th>{{ __('admin.global.student_name') }}</th>
                                                <th>رقم الجوال</th>
                                                {{-- <th>{{ __('admin.global.course_price') }}</th> --}}
                                                <th>{{ __('admin.global.paided_amount') }}</th>
                                                <th>{{ __('admin.global.remain') }}</th>
                                                <th>{{ __('admin.form.status') }}</th>
                                                <th>{{ __('admin.form.created_at') }}</th>
                                                <th>{{ __('admin.form.actions') }}</th>
                                                <th>{{ __('admin.global.invoice') }}</th>
                                            </tr>
                                            <!--end::Table row-->
                                        </thead>
                                        <!--end::Table head-->
                                        <!--begin::Table body-->
                                        <tbody class="fw-semibold text-gray-600">

                                        </tbody>
                                        <!--end::Table body-->
                                    </table>
                                </div>
                            </div>
                            <!--end::Table-->
                        </div>
                        <!--end::Card body-->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="kt_modal_new_card" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>{{ __('admin.global.add_new_invoice') }}</h2>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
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
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">

                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        window.datatable_url = "{{ route('admin.orders.datatable') }}";
    </script>
    <script src="{{ asset('admin_assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script src="{{ asset('admin_assets/js/dashboard/orders.js?v=' . $java_version) }}"></script>
    <script src="{{ asset('admin_assets/js/dashboard/handleDataTable.js?v=' . $java_version) }}"></script>
    <script>
        $(document).on('click', '.invoice_reminder', function(e) {
            e.preventDefault();
            let $this = $(e.currentTarget);
            let id = $this.data('id');
            let url = "{{ route('admin.orders.invoice.details', ['ID']) }}";
            let target_url = url.replace('ID', id);
            axios.get(`${target_url}`).then(response => {
                if (response.data.status == true) {
                    $("#kt_modal_new_card .modal-body").empty().html(response.data.item.render);
                    $("#kt_modal_new_card").modal("show");
                }
            });
        });
    </script>
    <script>
        // حفظ حالة التحديد
        let selectedRows = new Set();
        $(document).on('change', '.check-all', function() {
            let isChecked = $(this).is(':checked');
            $('#oc_datatable tbody .checkbox').each(function() {
                $(this).prop('checked', isChecked);
                let rowId = $(this).data('row-id');
                if (isChecked) {
                    selectedRows.add(rowId);
                } else {
                    selectedRows.delete(rowId);
                }
            });
        });

        // عند إعادة رسم الجدول، إعادة تعيين حالة التحديد
        $('#oc_datatable').on('draw.dt', function() {
            $('#oc_datatable tbody .checkbox').each(function() {
                let rowId = $(this).data('row-id');
                if (selectedRows.has(rowId)) {
                    $(this).prop('checked', true);
                }
            });
        });

        $(document).on('change', '.check-all, #oc_datatable tbody .checkbox', function() {
            let allChecked = $('#oc_datatable tbody .checkbox').length > 0 &&
                $('#oc_datatable tbody .checkbox:not(:checked)').length === 0;
            $('.check-all').prop('checked', allChecked);
            let checkedCount = $('#oc_datatable tbody .checkbox:checked').length;
            if (checkedCount > 0) {
                $('#invoice-amount-section').show(); 
                $('#search_section').hide(); 
            } else {
                $('#invoice-amount-section').hide();
                $('#search_section').show(); 
            }
        });

        $(document).on('click', '#send_invoice_to_selected', function() {
            let value = $('#invoice_amount').val(); 
            let route = $(this).data('route');  
            let checkedCount = $('#oc_datatable tbody .checkbox:checked').length;

            let selectedIds = [];
            $('#oc_datatable tbody .checkbox:checked').each(function() {
                selectedIds.push($(this).data('row-id')); 
            });

            if (selectedIds.length > 0 && value.trim() !== '') {
                Swal.fire({
                    title: 'هل أنت متأكد؟',
                    text: 'سيتم إرسال القيمة لجميع العناصر المحددة والتي عددها ' + checkedCount,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'نعم، أرسل',
                    cancelButtonText: 'إلغاء',
                }).then((result) => {
                    if (result.isConfirmed) {
                        axios.post(route, {
                            ids: selectedIds,
                            value: value
                        })
                        .then(response => {
                            Swal.fire({
                                title: 'تم الإرسال!',
                                text: 'تم إرسال البيانات بنجاح لجميع العناصر المحددة.',
                                icon: 'success',
                                confirmButtonText: 'حسنًا'
                            });
                        })
                        .catch(error => {
                            console.error('Error:', error);
                        });
                    } else {
                }
                });
            }
        });

        $(document).on('click', '#remove_selected', function() {
            let route = $(this).data('route');  
            let checkedCount = $('#oc_datatable tbody .checkbox:checked').length;
            let dt = $('#oc_datatable').DataTable();
            let selectedIds = [];
            $('#oc_datatable tbody .checkbox:checked').each(function() {
                selectedIds.push($(this).data('row-id')); 
            });

            if (selectedIds.length > 0) {
                Swal.fire({
                    title: 'هل أنت متأكد؟',
                    text: 'سيتم حذف جميع العناصر المحددة والتي عددها ' + checkedCount,
                    icon: 'danger',
                    showCancelButton: true,
                    confirmButtonText: 'نعم',
                    cancelButtonText: 'إلغاء',
                }).then((result) => {
                    if (result.isConfirmed) {
                        axios.post(route, {
                            ids: selectedIds,
                        })
                        .then(response => {
                            Swal.fire({
                                title: 'تم الحذف!',
                                text: 'تم حذف جميع الطلبات المحددة.',
                                icon: 'success',
                                confirmButtonText: 'حسنًا'
                            });
                            dt.draw();
                        })
                        .catch(error => {
                            console.error('Error:', error);
                        });
                    } else {
                }
                });
            }
        });
    </script>
@endpush
@push('modals')
@endpush
