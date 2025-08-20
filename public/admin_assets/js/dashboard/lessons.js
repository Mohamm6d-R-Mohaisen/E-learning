// تكوين الأعمدة والإعدادات للجدول
(function() {
    // تحديد ما إذا كان هناك معرف كورس في الرابط
    const urlParams = new URLSearchParams(window.location.search);
    const hasCourseId = urlParams.has('course_id');

    // تعريف الأعمدة الأساسية
    window.columns = [
        {
            data: 'id',
            name: 'id'
        },
        {
            data: 'name',
            name: 'name'
        }
    ];

    // إضافة عمود الكورس فقط إذا لم يكن هناك معرف كورس
    if (!hasCourseId) {
        window.columns.push({
            data: 'course',
            name: 'course'
        });
    }

    // إضافة باقي الأعمدة
    window.columns.push(
        {
            data: 'status',
            name: 'status'
        },
        {
            data: 'created_at',
            name: 'created_at'
        },
        {
            data: 'operations',
            name: 'operations',
            orderable: false,
            searchable: false
        }
    );

    // تعريف إعدادات الأعمدة
    window.columnDefs = [
        {
            targets: 0,
            orderable: false,
            searchable: false
        },
        {
            targets: -1,
            orderable: false,
            searchable: false
        }
    ];
})();