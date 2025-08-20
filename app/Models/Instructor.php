<?php

namespace App\Models;

use App\Http\Resources\Admin\InstructorResource;
use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\App;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Instructor extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, HasApiTokens, ModelTrait;
    
    protected $guarded = [];
    protected $guard_name = 'instructor';
    public $resource = InstructorResource::class;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'name',
        'phone_code',
        'phone',
        'email',
        'email_verified_at',
        'username',
        'description_en',
        'description_ar',
        'image',
        'whatsapp',
        'telegram',
        'password',
        'remember_token',
        'status',
        'category_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function scopeSearch($query, $request)
    {
        if (!empty($request->search['value'])) {
            $search = '%' . $request->search['value'] . '%';
            return $query->whereTranslationLike('name', 'LIKE' , '%' . $search . '%');
        }
        return $query;
    }

    // public function userComments()
    // {
    //     return $this->hasMany(Comment::class, 'user_id', 'id');
    // }
 
    public function getDescriptionAttribute()
    {
        if (App::getLocale() === 'en') {
            return $this->description_en;
        } else {
            return $this->description_ar;
        }
    }

    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // public function lessons()
    // {
    //     return $this->hasManyThrough(Lesson::class, Course::class, 'instructor_id', 'course_id');
    // }
}
