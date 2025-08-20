<?php

namespace App\Models;

use App\Http\Resources\Admin\UniversityResource;
use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable as Trans;
use Astrotomic\Translatable\Contracts\Translatable;

class University extends Model implements Translatable
{
    use HasFactory, Trans, ModelTrait;

    public $table = 'universities';
    public $resource = UniversityResource::class;
    public $translatedAttributes = ['name'];
    public $translatedForeignKey = 'university_id';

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

    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
