<?php

namespace App\Models;

use App\Http\Resources\Admin\SubscriptionResource;
use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable as Trans;
use Astrotomic\Translatable\Contracts\Translatable;

class Subscription extends Model implements Translatable
{
    use HasFactory, Trans, ModelTrait;

    public $resource = SubscriptionResource::class;
    public $translatedAttributes = ['name'];
    public $translatedForeignKey = 'subscription_id';

    protected $fillable = [
        'code',
        'tag_image',
        'payments_number',
        'satus',
    ];
    
    public function scopeSearch($query, $request)
    {
        if (!empty($request->search['value'])) {
            $search = '%' . $request->search['value'] . '%';
            return $query->whereTranslationLike('name', 'LIKE', '%' . $search . '%');
        }
        return $query;
    }

    // public function subscriptionFeatures()
    // {
    //     return $this->hasMany(SubscriptionFeature::class);
    // }

    // public function courses()
    // {
    //     return $this->belongsToMany(Course::class, 'course_subscriptions')
    //                 ->withTimestamps();
    // }

    // public function course($subscription_id)
    // {
    //     return $this->belongsToMany(Course::class, 'course_subscriptions', 'student_id', 'subscription_id')->where('subscription_id', $subscription_id)->withPivot('price')->first();
    // }

    public function freature($course_id)
    {
        return $this->hasMany(CourseSubscription::class)->where('course_id', $course_id)->first();
    }
}
