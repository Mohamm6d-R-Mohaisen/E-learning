<?php

namespace App\Models;

use App\Http\Resources\Admin\LessonResource;
use \DateTimeInterface;
use App\Traits\Auditable;
use App\Traits\MultiTenantModelTrait;
use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable as Trans;
use Illuminate\Support\Facades\Auth;
use Astrotomic\Translatable\Contracts\Translatable;

class Lesson extends Model implements Translatable
{
    use HasFactory, Trans, ModelTrait;

    public $resource = LessonResource::class;
    public $translatedAttributes = ['name'];
    public $translatedForeignKey = 'lesson_id';

    protected $fillable = [
        'course_id',
        'video',
        'slug',
        'position',
        'chapter',
        'is_free',
        'status',
    ];
    
    public function scopeSearch($query, $request)
{
    $search = $request->input('search');

    if (!empty($search)) {
            return $query->where('slug', 'like', "%$search%");
    }

    return $query;
}

    public function scopeGuard($query)
    {
        if (Auth::guard()->name == 'instructor') {
            return $query->whereHas('course', function($query) {
                $query->where('instructor_id', auth()->user()->id);
            });
        }
        return $query;
    }
    
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function file()
    {
         return $this->hasMany(File::class, 'owner_id')->where('owner_type', Lesson::class);
    }
}
