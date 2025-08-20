<div class="tableActions">
    <!-- Restore Button -->
    <a href="javascript:;" class="btn btn-success btn-sm" title="استعادة"
       data-kt-docs-table-filter="restore_row" 
       data-action="{{ route('admin.orders.restore', ['order' => $instance->id]) }}">
        <i class="fas fa-undo"></i>
    </a>
    
    <!-- Force Delete Button -->
    <a href="javascript:;" class="btn btn-danger btn-sm" title="حذف نهائي"
       data-kt-docs-table-filter="delete_row" 
       data-action="{{ route('admin.orders.forcedelete', ['order' => $instance->id]) }}">
        <i class="fas fa-trash-alt"></i>
    </a>
</div>
