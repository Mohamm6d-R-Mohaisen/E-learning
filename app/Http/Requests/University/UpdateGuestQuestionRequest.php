<?php

namespace App\Http\Requests\University;

use App\Http\Requests\BaseRequest;
use Illuminate\Http\Request;

class UpdateUniversityRequest extends BaseRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    // public function authorize()
    // {
    //     return false;
    // }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(Request $request)
    {
        return [
            'name_ar'           => ['required'],
            'name_en'           => ['nullable'],
            'status'            => ['nullable', 'in:0,1'],
        ];
    }
}
