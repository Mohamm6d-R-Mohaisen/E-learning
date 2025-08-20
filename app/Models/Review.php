<?php

namespace App\Models;

use App\Http\Resources\Admin\ReviewResource;
use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model 
{
    use HasFactory, ModelTrait;
    public $resource = ReviewResource::class;
    protected $fillable = [
        'image',
        'status',
    ];


    // public function createTranslation($request)
    // {
    //     foreach (config('translatable.locales') as $key) {
    //         foreach ($this->translatedAttributes as $attribute) {
    //             if ($this->checkNull($attribute . '_' . $key)) {
    //                 $this->{$attribute . ':' . $key} = $request[$attribute . '_' . $key];
    //             }
    //         }
    //         $this->save();
    //     }
    //     return $this;
    // }

    // function checkNull($key_name)
    // {
    //     return request()->has($key_name) && request()->$key_name != null && request()->$key_name != '';
    // }
}