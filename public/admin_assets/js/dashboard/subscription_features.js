

window.columns = [
    {data: 'id'},
    {data: 'name'},
    {data: 'subscription'},
    {data: 'created_at'},
    {data: 'operations'},
];
window.columnDefs = [
    {
        targets: 1,
        orderable: false,
        sorting:false
    },
    {
        targets: -1,
        orderable: false,
    },
];