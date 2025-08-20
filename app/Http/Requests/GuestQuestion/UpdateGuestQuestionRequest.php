<?php

namespace App\Http\Requests\GuestQuestion;

use App\Http\Requests\BaseRequest;
use Illuminate\Http\Request;

class UpdateGuestQuestionRequest extends BaseRequest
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
            'question_ar'       => ['required'],
            'question_en'       => ['required'],
            'answer_ar'         => ['required'],
            'answer_en'         => ['required'],
            'status'                => ['nullable', 'in:0,1'],
        ];
    }
}
