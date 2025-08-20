<?php

namespace App\Models;

use App\Http\Resources\Admin\MessageResource;
use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model 
{
    use HasFactory;
    public $resource = MessageResource::class;
    protected $fillable = [
        'title',
        'body',
        'course_id',
    ];

    public function students()
    {
        return $this->belongsToMany(Student::class, 'message_students', 'message_id', 'student_id')
            ->withTimestamps();
    }
}