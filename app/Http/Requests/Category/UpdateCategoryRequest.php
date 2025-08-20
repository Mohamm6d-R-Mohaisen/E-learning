<?php

namespace App\Http\Requests\Category;

use App\Http\Requests\BaseRequest;
use Illuminate\Http\Request;

class UpdateCategoryRequest extends BaseRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(Request $request)
    {
        return [
            // 'slug'              => ['required', 'max:255'],
            'image'             => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif'],
            'status'            => ['nullable', 'in:0,1'],
            'div_color'         => ['required'],
            'name_ar'           => ['required', 'max:255'],
            'name_en'           => ['required', 'max:255'],
            'description_ar'    => ['required'],
            'description_en'    => ['required'],
            'parent_id'         => ['nullable', 'exists:categories,id'],
        ];
    }
}
