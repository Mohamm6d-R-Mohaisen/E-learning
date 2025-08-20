<?php

namespace App\Http\Requests\Order;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

use Illuminate\Contracts\Validation\Validator;

class CreateOrderRequest extends BaseRequest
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
            'student_id'            => ['required', 'exists:students,id'],
            'course_id'             => ['required', 'exists:courses,id'],
            'subscription_id'       => ['required', 'exists:subscriptions,id'],
            // 'status'                => ['required' ],
            'amount'                => ['required', 'numeric', 'min:0'],
        ];  
    }
}
