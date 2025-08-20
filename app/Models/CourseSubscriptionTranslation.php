<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseSubscriptionTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_subscription_id',
        'description',
        'locale',
    ];
}
