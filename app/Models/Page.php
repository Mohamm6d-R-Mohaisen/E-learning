<?php

namespace App\Models;

use App\Http\Resources\Admin\PageResource;
use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Page extends Model
{
    use HasFactory, ModelTrait;

    public $table = 'pages';
    public $resource = PageResource::class;

    protected $fillable = [
        'slug',
        'name',
        'content',
    ];

    public function scopeSearch($query, $request)
    {
        if (!empty($request->search['value'])) {
            $search = '%' . $request->search['value'] . '%';
            return $query->where('name', 'LIKE', '%' . $search . '%');
        }
        return $query;
    }
  
}
