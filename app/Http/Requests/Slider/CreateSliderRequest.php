<?php

namespace App\Http\Requests\Slider;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

use Illuminate\Contracts\Validation\Validator;

class CreateSliderRequest extends BaseRequest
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
    public function rules()
    {
        return [
            'first_text_ar'               => ['required_if:first_text_en,==,null', 'max:255'],
            'first_text_en'               => ['required_if:first_text_ar,==,null', 'max:255'],
            'second_text_ar'               => ['required_if:second_text_en,==,null', 'max:255'],
            'second_text_en'               => ['required_if:second_text_ar,==,null', 'max:255'],
        ];
    }
}