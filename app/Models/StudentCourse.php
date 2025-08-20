<?php

namespace App\Models;

use App\Http\Resources\Admin\CourseResource;
use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentCourse extends Model
{
    use HasFactory;

    public $table = 'student_courses';
    protected $fillable = [
        'student_id',
        'course_id',
        'price',
    ];

    public function paymentInvoiceImages()
    {
        return $this->hasMany(PaymentInvoiceImage::class);
    }
}
