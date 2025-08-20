<?php

namespace App\Http\Requests\Instructor;

use App\Http\Requests\BaseRequest;
use App\Traits\Rule\CustomValidationRulesTrait;
use Illuminate\Http\Request;

class UpdateInstructorRequest extends BaseRequest
{
    use CustomValidationRulesTrait;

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
        $check_phone = $this->checkPhone('instructors', $this->request->get('phone_code'), $this->request->get('phone'), $request->instructor);

        return [
            'image'             => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif'],
            'name'              => ['required', 'max:255'],
            'email'             => ['required',],
            'password'          => ['nullable', 'max:255'],
            'username'          => ['required'],
            'phone'             => ['nullable', 'digits_between:9,15', $check_phone],
            'phone_code'        => ['nullable', 'numeric'],
            'description_en'    => ['required'],
            'description_ar'    => ['required'],
            'category_id'       => ['required', 'exists:categories,id'],

        ];
    }
}
