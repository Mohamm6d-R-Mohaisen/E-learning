<?php

namespace App\Models;

use App\Http\Resources\Admin\SliderResource;
use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable as Trans;
use Astrotomic\Translatable\Contracts\Translatable;

class Slider extends Model implements Translatable
{
    use HasFactory, Trans, ModelTrait;

    public $table = 'sliders';
    public $resource = SliderResource::class;
    public $translatedAttributes = ['first_text', 'second_text'];
    public $translatedForeignKey = 'slider_id';

    protected $fillable = [
        'video',
    ];
}
