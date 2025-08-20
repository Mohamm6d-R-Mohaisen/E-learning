@extends('admin.layouts.master', ['is_active_parent' => 'orders', 'is_active' => 'orders'])
@section('title')
    {{ __('admin.global.show_order') }}
@endsection
@section('css')
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/toastr.min.css') }}" />
@endsection
@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Post-->
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <!--begin::Container-->
            <div id="kt_content_container" class="container-xxl">
                <!--begin::Layout-->
                <div class="d-flex flex-column flex-lg-row">
                    <!--begin::Content-->
                    <div class="flex-lg-row-fluid me-lg-15 order-2 order-lg-1 mb-10 mb-lg-0">
                        <!--begin::Card-->
                        <div class="card card-flush pt-3 mb-5 mb-xl-10">
                            <!--begin::Card header-->
                            <div class="card-header">
                                <!--begin::Card title-->
                                <div class="card-title">
                                    <h2 class="fw-bold">{{ __('admin.global.order_details') }}</h2>
                                </div>
                                <!--begin::Card title-->
                            </div>
                            <!--end::Card header-->
                            <!--begin::Card body-->
                            <div class="card-body pt-3">

                                <!--begin::Section-->
                                <div class="mb-0">
                                    <!--begin::Title-->
                                    {{-- <h5 class="mb-4">Subscribed Products:</h5> --}}
                                    <!--end::Title-->
                                    <!--begin::Product table-->
                                    <div class="table-responsive">
                                        <!--begin::Table-->
                                        <table class="table align-middle table-row-dashed fs-6 gy-4 mb-0">
                                            <!--begin::Table head-->
                                            <thead>
                                                <!--begin::Table row-->
                                                <tr class="border-bottom border-gray-200 text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
                                                    <th class="min-w-150px">{{ __('admin.global.course') }}</th>
                                                    <th class="min-w-125px">{{ __('admin.form.status') }}</th>
                                                    <th class="min-w-125px">سعر الدورة وقت الشراء</th>
                                                    <th class="min-w-125px">{{ __('admin.global.paided_amount') }}</th>
                                                    <th class="min-w-125px">{{ __('admin.global.remain') }}</th>
                                                </tr>
                                                <!--end::Table row-->
                                            </thead>
                                            <!--end::Table head-->
                                            <!--begin::Table body-->
                                            <tbody class="fw-semibold text-gray-800">
                                                <tr>
                                                    <td>
                                                        <label class="w-150px">{{ $order->course->name }}</label>
                                                    </td>
                                                    <td class="order_status">{{ __('admin.global.' . $order->status) }}</td>
                                                    <td>{{ $order->total }} ريال</td>
                                                    <td id="total_order">{{ $order->amount_paid }} ريال</td>
                                                    <td id="remain">{{ $order->remain }} ريال</td>
                                                </tr>
                                            </tbody>
                                            <!--end::Table body-->
                                        </table>
                                        <!--end::Table-->
                                    </div>
                                    <!--end::Product table-->
                                </div>
                                <!--end::Section-->
                            </div>
                            <!--end::Card body-->
                        </div>
                        <!--end::Card-->

                        <!--begin::Card-->
                        <div class="card card-flush pt-3 mb-5 mb-xl-10">
                            <!--begin::Card header-->
                            <div class="card-header">
                                <!--begin::Card title-->
                                <div class="card-title">
                                    <h2>{{ __('admin.global.invoices') }}</h2>
                                </div>
                                <!--end::Card title-->
                                <div class="card-toolbar">
                                    @if ($order->status !== 'paided')
                                        <a href="" class="btn btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#kt_modal_new_card">{{ __('admin.global.add_new_invoice') }}</a>
                                    @endif
                                </div>
                            </div>
                            <!--end::Card header-->
                            <!--begin::Card body-->
                            <div class="card-body pt-2">
                                <!--begin::Tab Content-->
                                <div id="kt_referred_users_tab_content" class="tab-content">
                                    <!--begin::Tab panel-->
                                    <div id="kt_customer_details_invoices_1" class="tab-pane fade show active"
                                        role="tabpanel">
                                        <!--begin::Table wrapper-->
                                        <div class="table-responsive">
                                            <!--begin::Table-->
                                            <table id="kt_customer_details_invoices_table_1"
                                                class="table align-middle table-row-dashed fs-6 fw-bold gs-0 gy-4 p-0 m-0">
                                                <!--begin::Thead-->
                                                <thead class="border-bottom border-gray-200 fs-7 text-uppercase fw-bold">
                                                    <tr class="text-start text-gray-400">
                                                        <th class="min-w-100px">{{ __('admin.global.invoice_id') }}</th>
                                                        <th class="min-w-100px">{{ __('admin.global.amount') }}</th>
                                                        {{-- <th class="min-w-100px">{{ __('admin.form.status') }}</th> --}}
                                                        <th class="min-w-125px">{{ __('admin.global.date') }}</th>
                                                        <th class="min-w-125px">{{ __('admin.form.operations') }}</th>
                                                    </tr>
                                                </thead>
                                                <!--end::Thead-->
                                                <!--begin::Tbody-->
                                                <tbody class="fs-6 fw-semibold text-gray-600" id="invoices_table">
                                                    @foreach ($order->invoices as $invoice)
                                                        <tr>
                                                            <td>
                                                                <a href="#"
                                                                    class="text-gray-600 text-hover-primary">000{{ $invoice->id }}</a>
                                                            </td>
                                                            <td class="text-success">{{ $invoice->amount }} ريال</td>
                                                            {{-- <td>
                                                                <span class="badge badge-light-success">{{ __('admin.global.' . $invoice->status ) }}</span>
                                                            </td> --}}
                                                            <td>{{ $invoice->created_at->format('Y M D') }}</td>
                                                            <td class="deleteInvoice" data-id="{{ $invoice->id }}"><a href="#">حذف</a></td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                                <!--end::Tbody-->
                                            </table>
                                            <!--end::Table-->
                                        </div>
                                        <!--end::Table wrapper-->
                                    </div>
                                    <!--end::Tab panel-->
                                </div>
                                <!--end::Tab Content-->
                            </div>
                            <!--end::Card body-->
                        </div>
                        <!--end::Card-->
                    </div>
                    <!--end::Content-->
                    <!--begin::Sidebar-->
                    <div class="flex-column flex-lg-row-auto w-lg-250px w-xl-300px mb-10 order-1 order-lg-2">
                        <!--begin::Card-->
                        <div class="card card-flush mb-0" data-kt-sticky="true" data-kt-sticky-name="subscription-summary"
                            data-kt-sticky-offset="{default: false, lg: '200px'}"
                            data-kt-sticky-width="{lg: '250px', xl: '300px'}" data-kt-sticky-left="auto"
                            data-kt-sticky-top="150px" data-kt-sticky-animation="false" data-kt-sticky-zindex="95">
                            <!--begin::Card header-->
                            <div class="card-header">
                                <!--begin::Card title-->
                                <div class="card-title">
                                    <h2>{{ __('admin.global.summary') }}</h2>
                                </div>
                                <!--end::Card title-->

                            </div>
                            <!--end::Card header-->
                            <!--begin::Card body-->
                            <div class="card-body pt-0 fs-6">
                                <!--begin::Section-->
                                <div class="mb-7">
                                    <!--begin::Details-->
                                    <div class="d-flex align-items-center">
                                        <!--begin::Avatar-->
                                        <div class="symbol symbol-60px symbol-circle me-3">
                                            <img alt="Pic"
                                                src="{{ isset($order->student->image) ? $order->student->image : asset('admin_assets/media/avatars/blank.png') }}" />
                                        </div>
                                        <!--end::Avatar-->
                                        <!--begin::Info-->
                                        <div class="d-flex flex-column">
                                            <!--begin::Name-->
                                            <a href="#"
                                                class="fs-4 fw-bold text-gray-900 text-hover-primary me-2">{{ $order->student->full_name }}</a>
                                            <!--end::Name-->
                                            <!--begin::Email-->
                                            <a href="#"
                                                class="fw-semibold text-gray-600 text-hover-primary">{{ $order->student->email }}</a>
                                            <!--end::Email-->
                                        </div>
                                        <!--end::Info-->
                                    </div>
                                    <!--end::Details-->
                                </div>
                                <!--end::Section-->
                                <!--begin::Seperator-->
                                <div class="separator separator-dashed mb-7"></div>
                                <!--end::Seperator-->
                                <!--begin::Section-->
                                <div class="mb-7">
                                    <!--begin::Title-->
                                    <h5 class="mb-4">{{ __('admin.global.order_details') }}</h5>
                                    <!--end::Title-->
                                    <!--begin::Details-->
                                    <div class="mb-0">
                                        <!--begin::Plan-->
                                        <span class="badge badge-light-info me-2">{{ $order->course->name }}</span>
                                        <!--end::Plan-->
                                        <!--begin::Price-->
                                        {{-- <span class="fw-semibold text-gray-600">{{ $order->course->price }} ريال</span> --}}
                                        <!--end::Price-->
                                    </div>
                                    <!--end::Details-->
                                </div>
                                <!--end::Section-->
                                <!--begin::Seperator-->
                                <div class="separator separator-dashed mb-7"></div>
                                <!--end::Seperator-->
                                <!--begin::Section-->
                                <div class="mb-10">
                                    <!--begin::Title-->
                                    <h5 class="mb-4">{{ __('admin.global.payment_details') }}</h5>
                                    <!--end::Title-->
                                    <!--begin::Details-->
                                    <div class="mb-0">
                                        <!--begin::Card info-->
                                        <div class="fw-semibold text-gray-600 d-flex align-items-center">
                                            صور الإيصالات
                                        </div>
                                        <!--end::Card info-->
                                        <!--begin::Card expiry-->
                                        <div class="fw-semibold text-gray-600">
                                            @foreach ($order->paymentInvoiceImages as $payment_invoice_mage)
                                                <img src="{{ $payment_invoice_mage->image }}" class="ms-2 mt-3"
                                                    alt="" style="width:100px;" />
                                            @endforeach
                                        </div>
                                        <!--end::Card expiry-->
                                    </div>
                                    <!--end::Details-->
                                </div>
                                <!--end::Section-->
                                <!--begin::Seperator-->
                                <div class="separator separator-dashed mb-7"></div>
                                <!--end::Seperator-->
                                <!--begin::Section-->
                                <div class="mb-10">
                                    <!--begin::Title-->
                                    <h5 class="mb-4">{{ __('admin.global.other_details') }}</h5>
                                    <!--end::Title-->
                                    <!--begin::Details-->
                                    <table class="table fs-6 fw-semibold gs-0 gy-2 gx-2">
                                        <!--begin::Row-->
                                        <tr class="">
                                            <td class="text-gray-400" style="text-align: right;">
                                                {{ __('admin.global.order_id') }}:</td>
                                            <td class="text-gray-800" style="text-align: right;">{{ $order->id }}</td>
                                        </tr>
                                        <!--end::Row-->
                                        <!--begin::Row-->
                                        <tr class="">
                                            <td class="text-gray-400" style="text-align: right;">
                                                {{ __('admin.global.started') }}:</td>
                                            <td class="text-gray-800" style="text-align: right;">
                                                {{ $order->created_at->format('Y M D') }}</td>
                                        </tr>
                                        <!--end::Row-->
                                        <!--begin::Row-->
                                        <tr class="">
                                            <td class="text-gray-400" style="text-align: right;">
                                                {{ __('admin.form.status') }}:</td>
                                            <td style="text-align: right;">
                                                <span class="badge order_status @if ($order->status == 'paided' || $order->status == 'partial_paided') badge-light-success @else badge-light-danger @endif">{{ __('admin.global.' . $order->status) }}</span>
                                            </td>
                                        </tr>
                                        <!--end::Row-->
                                    </table>
                                    <!--end::Details-->
                                </div>
                                <!--end::Section-->

                            </div>
                            <!--end::Card body-->
                        </div>
                        <!--end::Card-->
                    </div>
                    <!--end::Sidebar-->
                </div>
                <!--end::Layout-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Post-->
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
                    <form id="add_invoice_form" class="form"
                        action="{{ route('admin.orders.add_invoice', $order->id) }}"
                        enctype="multipart/form-data" method="POST">
                        @csrf
                        <div class="d-flex flex-column mb-7 fv-row">
                            <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                <span class="required">{{ __('admin.global.amount') }}</span>
                                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip"
                                    title="Amount of the paided invoice"></i>
                            </label>
                            <input type="text" class="form-control form-control-solid" placeholder="" name="amount"
                                value="" />
                        
                        </div>
                        <div class="card card-flush">
                <div class="card-header card-header justify-content-center p-5">
                    <div class="card-toolbar">
                        <div class="image-input image-input-outline image-input-placeholder image-input-empty" data-kt-image-input="true">
                            <!--begin::Preview existing avatar-->
                            <div class="image-input-wrapper w-200px h-200px" style="background-image: url( {{asset('admin_assets/media/auth/bg9.jpg')}})"></div>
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
                        <div class="text-center pt-15">
                            <button type="reset" id="kt_modal_new_card_cancel"
                                class="btn btn-light me-3">{{ __('admin.global.discard') }}</button>
                            <button type="submit" id="submit_btn" class="btn btn-primary">
                                <span class="indicator-label">{{ __('admin.form.save') }}</span>
                                <span class="indicator-progress">لحظة
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    {{-- <script src="{{ asset('frontend/assets/js/toastr.min.js') }}"></script> --}}
    <script>
        $('#submit_btn').on('click', function(e) {
            e.preventDefault();
            let $this = $(e.currentTarget);
            const submitButton = $('#submit_btn');
            const formjs = $('#add_invoice_form');
            let action = formjs.attr('action');
            submitButton.prop('disabled', true);
            let formData = new FormData(formjs[0]);
            $('.indicator-progress').show();
            $('.indicator-label').hide();

            axios.post(`${action}`, formData).then(response => {
                if (response.data.status) {
                    $('.modal').modal('hide');
                    $('#total_order').html(response.data.item.order.amount_paid);
                    $('.order_status').html(response.data.item.order.status);
                    $('#remain').html(response.data.item.order.remain);
                    $("#invoices_table").append(
                        `<tr><td><a href="#" class="text-gray-600 text-hover-primary">000` + response
                        .data.item.invoice.id + `</a></td>` +
                        `<td class="text-success">` + response.data.item.invoice.amount + ` ريال</td>` +
                        `<td>` + response.data.item.invoice.date + `</td>` +
                        `<td class="deleteInvoice" data-id="` + response.data.item.invoice.id + `"><a href="#">حذف</a></td></tr>`
                    );

                    toastr['success'](response.data.message);
                } else {
                    toastr["error"](response.data.message);
                }
            }).catch(err => {

            });

            submitButton.prop('disabled', false);
            $('.indicator-progress').hide();
            $('.indicator-label').show();

        });
    </script>
    <script>
        $(document).on('click', '.deleteInvoice', function(e) {
            e.preventDefault();
            let answer = window.confirm("ھل أنت متأكد من عملیة الحذف؟");
            let id = $(this).data("id");
            let url = "{{ route('admin.orders.delete_invoice', ['ID']) }}";
            var $tr = $(this).closest('tr');
            
            if (answer) {
                $.ajax({
                    type: "DELETE",
                    url: url.replace('ID', id),
                    data: {
                        id: id,
                        _token: "{{ csrf_token() }}",
                    },
                    success: function(response) {
                        if (response) {
                            //on success, hide element user wants to delete.
                            $tr.find('td').fadeOut(1000, function() {
                                $tr.remove();
                            });
                            toastr['success']('تم الحذف بنجاح');
                            $('#total_order').html(response.item.order.amount_paid);
                            $('.order_status').html(response.item.order.status);
                            $('#remain').html(response.item.order.remain);
                        }
                    }
                });
            } else {
                e.stopImmediatePropagation();
                e.preventDefault();
            }
        });
    </script>
@endpush
