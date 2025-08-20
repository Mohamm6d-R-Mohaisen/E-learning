window.columns = [
    {data: 'course'},
    {data: 'student'},
    {data: 'phone'},
    {data: 'paided_amount'},
    {data: 'remain'},
    {data: 'status'},
    {data: 'deleted_at'},
    {data: 'trash_operations'}
];

window.columnDefs = [
    {
        targets: 0,
        orderable: false,
        sorting: false
    },
    {
        targets: -1,
        orderable: false,
    },
];

// Handle restore button click
$(document).on('click', '[data-kt-docs-table-filter="restore_row"]', function(e) {
    e.preventDefault();
    let button = $(this);
    let action = button.data('action');
    
    Swal.fire({
        title: 'هل أنت متأكد؟',
        text: 'سيتم استعادة هذا الطلب',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'نعم، استعد',
        cancelButtonText: 'إلغاء',
        customClass: {
            confirmButton: 'btn btn-success',
            cancelButton: 'btn btn-secondary'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            axios.put(action, {
                _token: $('meta[name="csrf-token"]').attr('content')
            })
            .then(response => {
                if (response.data.status) {
                    toastr.success(response.data.message);
                    $('#oc_datatable').DataTable().ajax.reload();
                }
            })
            .catch(error => {
                toastr.error('حدث خطأ أثناء الاستعادة');
            });
        }
    });
});

// Handle force delete button click
$(document).on('click', '[data-kt-docs-table-filter="delete_row"]', function(e) {
    e.preventDefault();
    let button = $(this);
    let action = button.data('action');
    
    Swal.fire({
        title: 'هل أنت متأكد؟',
        text: 'سيتم حذف هذا الطلب نهائياً',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'نعم، احذف',
        cancelButtonText: 'إلغاء',
        customClass: {
            confirmButton: 'btn btn-danger',
            cancelButton: 'btn btn-secondary'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            axios.delete(action, {
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                }
            })
            .then(response => {
                if (response.data.status) {
                    toastr.success(response.data.message);
                    $('#oc_datatable').DataTable().ajax.reload();
                }
            })
            .catch(error => {
                toastr.error('حدث خطأ أثناء الحذف');
            });
        }
    });
}); 