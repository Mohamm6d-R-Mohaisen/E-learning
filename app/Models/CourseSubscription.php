<?php

namespace App\Models;

use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable as Trans;
use Illuminate\Support\Facades\Auth;
use Astrotomic\Translatable\Contracts\Translatable;

class CourseSubscription extends Model
{
    use HasFactory, Trans, ModelTrait;
    public $translatedAttributes = ['description'];
    public $translatedForeignKey = 'course_subscription_id';

    protected $fillable = [
        'course_id',
        'subscription_id',
        'price',
    ];
}