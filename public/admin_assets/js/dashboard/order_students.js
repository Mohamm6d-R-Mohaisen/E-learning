window.columns = [
    {data: 'id'},
    {data: 'name'},
    {data: 'enrolled_courses'},
    {data: 'total_orders'},
    {data: 'total_paid'},
    {data: 'total_remaining'},
    {data: 'payments_count'}
];

window.columnDefs = [
    {
        targets: 0,
        orderable: false,
        sorting: false
    },
    {
        targets: [3, 4, 5, 6],
        className: 'text-center'
    }
];





