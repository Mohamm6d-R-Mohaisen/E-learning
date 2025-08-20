<?php

namespace App\Http\Requests\GuestQuestion;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

use Illuminate\Contracts\Validation\Validator;

class CreateGuestQuestionRequest extends BaseRequest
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
            'question_ar'       => ['required'],
            'question_en'       => ['required'],
            'answer_ar'         => ['required'],
            'answer_en'         => ['required'],
            'status'                => ['nullable', 'in:0,1'],
        ];
    }
}