@extends('admin.layouts.master', ['is_active_parent' => 'user_management','is_active'=> 'home'])
@section('title')
    {{ __('admin.global.students') }}
@endsection
@section('content')

                    <!----------------------------------------Tabs Start---------------------------->
                    <div class="card card-flush">
                        <!--begin::Card header-->
                        <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                            <!--begin::Card title-->
                            <div class="card-title">
                                <!--begin::Search-->
                                <div class="d-flex align-items-center gap-4">
                                    <div class="position-relative my-1">
                                        <!--begin::Svg Icon | path: icons/duotune/general/gen021.svg-->
                                        <span class="svg-icon svg-icon-1 position-absolute ms-4">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2"
                                                    rx="1" transform="rotate(45 17.0365 15.1223)"
                                                    fill="currentColor"></rect>
                                                <path
                                                    d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z"
                                                    fill="currentColor"></path>
                                            </svg>
                                        </span>
                                        <!--end::Svg Icon-->
                                        <input type="text" class="form-control form-control-solid w-250px ps-14"
                                            data-kt-docs-table-filter="search"
                                            placeholder="{{ __('admin.global.search_by_student_name') }}">
                                    </div>
                                    <!-- Begin::Time Filter -->
                                    <div class="ms-4">
                                        <select id="kt_filter_time" data-control="select2" data-hide-search="true"
                                            class="w-125px form-select form-select-solid form-select-sm">
                                            <option value="all" selected="selected">كل الفترات</option>
                                            <option value="today">اليوم</option>
                                            <option value="yesterday">الأمس</option>
                                            <option value="last_week">الأسبوع الماضي</option>
                                            <option value="last_month">الشهر الماضي</option>
                                            <option value="last_3_months">آخر 3 أشهر</option>
                                            <option value="last_6_months">آخر 6 أشهر</option>
                                            <option value="last_year">السنة الماضية</option>
                                        </select>
                                    </div>
                                    <!-- End::Time Filter -->
                                </div>
                                <!--end::Search-->
                                <!--begin::Export buttons-->
                                <div id="kt_ecommerce_report_views_export" class="d-none"></div>
                                <!--end::Export buttons-->
                            </div>
                            <!--end::Card title-->
                            <!--begin::Card toolbar-->
                            <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                                <button type="button" class="btn btn-light-primary" id="export_excel_btn">
                                    <i class="ki-duotone ki-exit-up fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    تصدير Excel
                                </button>
                            </div>
                            <!--end::Card toolbar-->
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
                                            <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
                                                <th class="text-center">#</th>
                                                <th>{{ __('admin.form.name') }}</th>
                                             
                                                <th>الدورات المسجلة</th>
                                                <th class="text-center">إجمالي الطلبات</th>
                                                <th class="text-center">إجمالي المدفوع</th>
                                                <th class="text-center">إجمالي المتبقي</th>
                                                <th class="text-center">عدد الدفعات</th>
                                              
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
                    <!-----------------------------------------Tabs End----------------------------->
                </div>
            </div>
        </div>
    </div>

@endsection
@push('scripts')
    <script>
        window.datatable_url = "{{ route('admin.orders_students.datatable') }}";
    </script>
    <script src="{{ asset('admin_assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script src="{{ asset('admin_assets/js/dashboard/order_students.js?v=' . $java_version) }}"></script>
    <script src="{{ asset('admin_assets/js/dashboard/handleDataTable.js?v=' . $java_version) }}"></script>
    
    <script>
        $(document).ready(function() {
            $('#export_excel_btn').on('click', function() {
                // جمع قيم الفلاتر
                const timeFilter = $('#kt_filter_time').val();
                const searchValue = $('[data-kt-docs-table-filter="search"]').val();
                
                // بناء URL مع المعاملات
                let exportUrl = "{{ route('admin.orders_students.export') }}";
                let params = new URLSearchParams();
                
                if (timeFilter && timeFilter !== 'all') {
                    params.append('time_filter', timeFilter);
                }
                
                if (searchValue) {
                    params.append('search', searchValue);
                }
                
                if (params.toString()) {
                    exportUrl += '?' + params.toString();
                }
                
                // فتح رابط التحميل
                window.open(exportUrl, '_blank');
            });
        });
    </script>
@endpush
@push('modals')
    <div class="modal fade uploadeFile" tabindex="-1" id="kt_modal_1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title">{{ __('admin.form.upload_file') }}</h3>
                </div>
                <div class="modal-body">
                    <p class="hint">{{ __('admin.form.you_can_upload_just_excel_file') }}</p>
                    <div class="container">
                        <div class="row">
                            <div class="col-md-8">
                                <form action="" method="post" enctype="multipart/form-data"
                                    id="import-excel-form">
                                    @csrf
                                    <input type="file" name="importExcel" class="form-control mb-2">
                                </form>
                            </div>
                            <div class="col-md-4">
                                <a href="{{ asset('admin_assets/files/excel_formats/Admin Excel Template Sheet.xlsx') }}"
                                    download="Admin Excel Template Sheet"
                                    class="btn btn-primary p-3">{{ __('admin.admins.excel_formt') }}</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light"
                        data-bs-dismiss="modal">{{ __('admin.admins.close') }}</button>
                    <button type="submit" class="btn btn-primary"
                        form="import-excel-form">{{ __('admin.admins.upload_file') }}</button>
                </div>
            </div>
        </div>
    </div>
@endpush
