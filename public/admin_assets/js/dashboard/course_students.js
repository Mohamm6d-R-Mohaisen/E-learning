window.columns = [
    {data: 'student_name'},
    {data: 'course_price'},
    {data: 'paided_amount'},
    {data: 'remain'},
    {data: 'payments_count'},
    
];

window.columnDefs = [
    {
        targets: 0,
        orderable: true,
        searchable: true
    },
    {
        targets: -1,
        orderable: false,
        searchable: false
    },
   
]; 