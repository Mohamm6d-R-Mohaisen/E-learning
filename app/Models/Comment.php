<?php

namespace App\Models;

use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory, ModelTrait;

    public $table = 'comments';

    protected $fillable = [
        'comment',
        'lesson_id',
        'status',
    ];
}
