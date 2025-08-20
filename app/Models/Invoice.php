<?php

namespace App\Models;

use App\Http\Resources\Admin\OrderResource;
use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory, ModelTrait;

    // public $resource = OrderResource::class;

    protected $fillable = [
        'order_id',
        'course_id',
        'amount',
        'image',
    ];

    protected $appends = [
        'date'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function getDateAttribute()
    {
        return \Carbon\Carbon::parse($this->created_at)->format('Y M D');
    }
}
