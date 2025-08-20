<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray(Request $request)
    {
        $operations = view('admin.students.sub.operations', ['instance' => $this])->render();
        $status = view('admin.students.sub.active', ['instance' => $this])->render();

        // حساب مجموع الطلبات والمبالغ
        $total_orders_amount = $this->orders->sum('total');
        $total_paid_amount = $this->orders->sum('amount_paid');
        $total_remaining = $this->orders->sum('remain');
        
        // عدد الدفعات من خلال العلاقة بين الطلبات والدفعات
        $payments_count = $this->orders->sum(function($order) {
            return $order->invoices->count();
        });

        // أسماء الكورسات التي سجل فيها الطالب
        $enrolled_courses = $this->orders->map(function($order) {
            return $order->course ? $order->course->name : null;
        })->filter()->implode(', ');

        return [
            'id'                => $this->id,
            'name'             => $this->full_name,
            'email'            => $this->email ?? '-',
            'phone'            => $this->phone,
            'enrolled_courses' => $enrolled_courses ?: '-',
            'total_orders'     => $total_orders_amount,  
            'total_paid'       => $total_paid_amount,
            'total_remaining'  => $total_remaining,
            'payments_count'   => $payments_count,
            'status'           => $status,
            'created_at'       => $this->created_at->format('Y-m-d'),
            'operations'       => $operations,
        ];
    }
}
