
<button class="btn invoice_reminder" data-id={{ $instance->id }} data-bs-target="#kt_modal_new_card" style="padding:0.6rem !important;" data-kt-docs-table-filter="invoice_row" data-action="{{route('admin.orders.invoice.details', ['order_id'=> $instance->id])}}">
فاتورة تذكير
</button>