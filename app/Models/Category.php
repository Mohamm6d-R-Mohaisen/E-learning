<?php

namespace App\Models;

use App\Http\Resources\Admin\CategoryResource;
use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable as Trans;
use Astrotomic\Translatable\Contracts\Translatable;

class Category extends Model implements Translatable
{
    use HasFactory, Trans, ModelTrait;

    public $resource = CategoryResource::class;
    public $translatedAttributes = ['name', 'description'];
    public $translatedForeignKey = 'category_id';
    public $translatedLocales = ['en', 'ar'];
    protected $fillable = [
        'image',
        'slug',
        'div_color',
        'status',
        'parent_id',
    ];

    public function scopeSearch($query, $request)
    {
        if (!empty($request->search['value'])) {
            $search = '%' . $request->search['value'] . '%';
            return $query->whereTranslationLike('name', 'LIKE', '%' . $search . '%');
        }
        return $query;
    }
    
    public function createTranslation($request)
    {
        foreach (config('translatable.locales') as $key) {
            foreach ($this->translatedAttributes as $attribute) {
                if(isset($request[$attribute . '_' . $key]) && $request[$attribute . '_' . $key] !== null){
                    $this->{$attribute . ':' . $key} = $request[$attribute . '_' . $key];
                }
            }
            $this->save();
        }
        return $this;
    }

    public function translateOrAny($field) 
    {
        $locale = app()->getLocale();

        if(isset($this->translate($locale)->$field)){
            return $this->$field;
        }
        else{
            return $this->translate('en')->$field ?? $this->translate('ar')->$field ?? '';
        }
    }

    // علاقة التصنيف الأب
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // علاقة التصنيفات الفرعية
    public function childrens()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // public function scopeSpecializations($query)
    // {
    //     return $query->where('type', 'specialization');
    // }
}
