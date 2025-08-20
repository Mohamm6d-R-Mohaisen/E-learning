<?php

namespace App\Models;

use App\Http\Resources\Admin\OrderResource;
use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentInvoiceImage extends Model
{
    use HasFactory, ModelTrait;

    protected $fillable = [
        'order_id',
        'student_course_id',
        'image',
    ];
}
