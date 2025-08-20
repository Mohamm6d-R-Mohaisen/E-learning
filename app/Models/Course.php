<?php

namespace App\Models;

use App\Http\Resources\Admin\CourseResource;
use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable as Trans;
use Illuminate\Support\Facades\Auth;
use Astrotomic\Translatable\Contracts\Translatable;

class Course extends Model implements Translatable
{
    use HasFactory, Trans, ModelTrait;

    public $table = 'courses';
    public $resource = CourseResource::class;
    public $translatedAttributes = ['name', 'description', 'course_result_desc'];
    public $translatedForeignKey = 'course_id';

    protected $fillable = [
        'image',
        'duration',
        'introduction_video',
        'slug',
        'instructor_id',
        'has_certificate',
        'language',
        'status',
        'category_id',
        'university_id',
    ];

    public function scopeSearch($query, $request)
    {
        if (!empty($request->search['value'])) {
            $search = '%' . $request->search['value'] . '%';
            return $query->whereTranslationLike('name', 'LIKE', '%' . $search . '%');
        }
        return $query;
    }

    public function scopeGuard($query)
    {
        if (Auth::guard()->name == 'instructor') {
            return $query->where('instructor_id', auth()->user()->id);
        }
        return $query;
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'student_courses', 'course_id', 'student_id');
    }

    public function subscripedStudents()
    {
        return $this->hasMany(Order::class)->whereNot('status', 'pending')->whereNot('status', 'refused');
    }

    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class)->orderBy('position')->active();
    }

    public function ordersPaided()
    {
        return $this->hasMany(Order::class)->where('status', 'paided')->count();
    }

    public function ordersPartialPaided()
    {
        return $this->hasMany(Order::class)->where('status', 'partial_paided')->count();
    }

    public function ordersNotPaided()
    {
        return $this->hasMany(Order::class)->where('status', 'pending')->count();
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function subscriptions()
    {
        return $this->belongsToMany(Subscription::class, 'course_subscriptions')->withPivot('price');    
    }

    public function university()
    {
        return $this->belongsTo(University::class);
    }
}
