<form id="add_form_modal" class="form" action="{{ route('admin.orders.add_invoice_reminder', ['order_id' => $order->id]) }}" method="POST">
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
    <div class="text-center pt-15">
        <button id="form_btn_submit" class="btn btn-primary">
            <span class="indicator-label">إرسال فاتورة بهذا المبلغ</span>
        </button>
        <button type="reset" id="kt_modal_new_card_cancel" class="btn btn-light me-3">{{ __('admin.global.discard') }}</button>
    </div>
</form>