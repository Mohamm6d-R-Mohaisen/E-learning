<?php

namespace App\Models;

use App\Http\Resources\Admin\StudentResource;
use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Student extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, HasApiTokens, ModelTrait;
    
    protected $guarded = [];
    protected $guard_name = 'student';
    public $resource = StudentResource::class;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'date_of_birth',
        'mac_id',
        'phone_code',
        'phone',
        'email',
        'email_verified_at',
        'password',
        'remember_token',
        'status',
        'image',
        'otp',
        'otp_expired_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'otp',
        'otp_expired_at',
        'mac_id',
    ];

    protected $appends = [
        'full_name',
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
    $search = $request->input('search');

    if (!empty($search)) {
        return $query->where(function ($q) use ($search) {
            $q->where('first_name', 'like', "%$search%")
              ->orWhere('last_name', 'like', "%$search%");
        });
    }

    return $query;
}

    public function scopeTimeFilter($query, $timeFilter)
    {
       

        if (!empty($timeFilter)) {
            return $query->whereHas('orders', function($q) use ($timeFilter) {
                $now = now();
                
                match($timeFilter) {
                    'today' => $q->whereDate('created_at', $now),
                    'yesterday' => $q->whereDate('created_at', $now->copy()->subDay()),
                    'last_week' => $q->whereBetween('created_at', [$now->copy()->subWeek(), $now]),
                    'last_month' => $q->whereBetween('created_at', [$now->copy()->subMonth(), $now]),
                    'last_3_months' => $q->whereBetween('created_at', [$now->copy()->subMonths(3), $now]),
                    'last_6_months' => $q->whereBetween('created_at', [$now->copy()->subMonths(6), $now]),
                    'last_year' => $q->whereBetween('created_at', [$now->copy()->subYear(), $now]),
                    default => null
                };
            });
        }
        
        return $query;
    }
  
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'student_courses', 'student_id', 'course_id');
    }

    // get the details of this purchased course
    public function course($course_id)
    {
        return $this->belongsToMany(Course::class, 'student_courses', 'student_id', 'course_id')->where('course_id', $course_id)->withPivot('price')->first();
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'user_id', 'id');
    }

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    // get the details of selected course order
    public function order($course_id)
    {
        return $this->hasMany(Order::class)->where('course_id', $course_id)->first();
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // public function subscription()
    // {
    //     return $this->belongsTo(Subscription::class);
    // }
}
