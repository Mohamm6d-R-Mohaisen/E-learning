<?php

namespace App\Http\Requests\Student;

use App\Http\Requests\BaseRequest;
use App\Traits\Rule\CustomValidationRulesTrait;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

use Illuminate\Contracts\Validation\Validator;

class CreateStudentRequest extends BaseRequest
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
    public function rules()
    {
        $check_phone = $this->checkPhone('students', $this->request->get('phone_code'), $this->request->get('phone'));

        return [
            'first_name'        => ['required', 'max:255'],
            'last_name'         => ['required', 'max:255'],
            'email'             => ['required',  'unique:students,email'],
            'password'          => ['required', 'max:255'],
            'phone'             => ['required', 'digits_between:9,15', $check_phone],
            'phone_code'        => ['required', 'numeric'],
        ];
    }
}