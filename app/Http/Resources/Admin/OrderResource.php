<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $operations = view('admin.orders.sub.operations', ['instance' => $this])->render();
        $trash_operations = view('admin.orders.sub.trash_operations', ['instance' => $this])->render();
        $status = view('admin.orders.sub.status', ['instance' => $this])->render();
        $invoice = view('admin.orders.sub.invoice', ['instance' => $this])->render();
        $check = view('admin.orders.sub.check', ['instance' => $this])->render();

        return [
            'id'            => $this->id,
            'student'       => $this->student->full_name,
            'phone'         => $this->phone_code.$this->student->phone,
            'invoice'       => $invoice,
            'status'        => $status,
            'course'        => $this->course->name,
            'paided_amount' => number_format($this->amount_paid, 0),
            // 'course_price'  => $this->course->price,
            'remain'        => number_format($this->remain, 0),
            'created_at'    => $this->created_at->format('Y-m-d'),
            'deleted_at'    => $this->deleted_at ? $this->deleted_at->format('Y-m-d') : '-',
            'check'         => $check,
            'operations'    => $operations,
            'trash_operations' => $trash_operations,
            
            // إضافة البيانات المطلوبة لطلاب الكورس
            'student_name'    => $this->student->full_name,
            'course_price'   => number_format($this->total, 0), // سعر الكورس الكامل مع التنسيق
            'payments_count' => $this->invoices->count(), // عدد الدفعات
        ];
    }
}
