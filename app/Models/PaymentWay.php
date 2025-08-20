<?php

namespace App\Models;

use App\Http\Resources\Admin\PaymentWayResource;
use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable as Trans;
use Astrotomic\Translatable\Contracts\Translatable;

class PaymentWay extends Model implements Translatable
{
    use HasFactory, Trans, ModelTrait;

    public $table = 'payment_ways';
    public $resource = PaymentWayResource::class;
    public $translatedAttributes = ['name', 'description'];
    public $translatedForeignKey = 'payment_way_id';

    protected $fillable = [
        'status',
    ];

    public function scopeSearch($query, $request)
    {
        if (!empty($request->search['value'])) {
            $search = '%' . $request->search['value'] . '%';
            return $query->whereTranslationLike('name', 'LIKE', '%' . $search . '%');
        }
        return $query;
    }
 
}
