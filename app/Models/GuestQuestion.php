<?php

namespace App\Models;

use App\Http\Resources\Admin\GuestQuestionResource;
use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable as Trans;
use Astrotomic\Translatable\Contracts\Translatable;

class GuestQuestion extends Model implements Translatable
{
    use HasFactory, Trans, ModelTrait;

    public $table = 'guest_questions';
    public $resource = GuestQuestionResource::class;
    public $translatedAttributes = ['question', 'answer'];
    public $translatedForeignKey = 'guest_question_id';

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
