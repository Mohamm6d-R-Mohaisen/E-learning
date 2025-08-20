<?php

namespace App\Models;

use App\Http\Resources\Admin\OrderResource;
use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, ModelTrait, SoftDeletes;

    public $resource = OrderResource::class;

    protected $fillable = [
        'student_id',
        'course_id',
        'status',
        'total', // this is the course price, it stored once
        'remain', // it is updated when every invoice transaction created
        'amount_paid', // it is updated when every invoice transaction created
        'payment_way_id',
        'course_subscription_id',
    ];

    protected $appends = [
        'date',
    ];
 
    public function scopeSearch($query, $request)
    { 
        if ($request->has('search') && !empty($request->search) && $request->search !== null) {
            $search = '%' . $request->search . '%';
             $query->whereHas('student', function($query2) use ($search) {
                $query2->where(function($q) use ($search){
                    $q->where(function($r) use ($search){
                        $r->where('first_name', 'LIKE', '%' . $search . '%')
                        ->orWhere('last_name', 'LIKE', '%' . $search . '%');
                    });
                });
            });
        }
    
        if ($request->has('course_id') && !empty($request->course_id) && $request->course_id !== 'all') {
            $query->where('course_id', $request->course_id);
        }
    
        if ($request->has('status') && !empty($request->status) && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
    
        return $query;
    }

    public const STATUS_TYPES = [
        '0' => 'paided',
        '1' => 'partial_paided',
        '2' => 'pending',
        '3' => 'refused',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function getDateAttribute()
    {
        return $this->created_at->format('Y M D');
    }

    // public function totalInvoicesAmount($order_id)
    // {
    //     return $this->hasMany(Invoice::class)->where('order_id', $order_id)->where('status', 'paided')->get()->sum('amount');
    // }

    // public function getTotalInvoicesAmountAttribute()
    // {
    //     return $this->total - $this->remain;
    // }

    public function paymentInvoiceImages()
    {
        return $this->hasMany(PaymentInvoiceImage::class);
    }

    public function orderInvoiceReport()
    {
        return $this->hasOne(OrderInvoiceReport::class) ;
    }

    public function courseSubscription()
    {
        return $this->belongsTo(CourseSubscription::class);
    }
}
