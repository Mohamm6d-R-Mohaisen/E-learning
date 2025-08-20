<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Http\Request;

class OrderStudentsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        return Student::with([
            'orders',
            'orders.course',
            'orders.invoices'
        ])
        ->whereHas('orders')
        ->orderBy('id', 'DESC')
        ->search($this->request)
        ->timeFilter($this->request->time_filter)
        ->get();
    }

    public function headings(): array
    {
        return [
            '#',
            'اسم الطالب',
            'رقم الهاتف',
            'الدورات المسجلة',
            'إجمالي الطلبات',
            'إجمالي المدفوع',
            'إجمالي المتبقي',
            'عدد الدفعات',
            'تاريخ التسجيل'
        ];
    }

    public function map($student): array
    {
        $courses = $student->orders->map(function($order) {
            return $order->course->name ?? '';
        })->unique()->implode(', ');

        $totalOrders = number_format($student->orders->sum('total'), 0);
        $totalPaid = number_format($student->orders->sum('amount_paid'), 0);
        $totalRemain = number_format($student->orders->sum('remain'), 0);
        $totalPayments = $student->orders->sum(function($order) {
            return $order->invoices->count();
        });

        return [
            $student->id,
            $student->full_name,
            '+' . $student->phone_code . ' ' . $student->phone,
            $courses,
            $totalOrders,
            $totalPaid,
            $totalRemain,
            $totalPayments,
            $student->created_at->format('Y-m-d')
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            'A:I' => ['alignment' => ['horizontal' => 'center']],
        ];
    }
} 