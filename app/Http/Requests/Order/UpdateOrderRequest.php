<?php

namespace App\Http\Requests\Order;

use App\Http\Requests\BaseRequest;
use Illuminate\Http\Request;

class UpdateOrderRequest extends BaseRequest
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
            'student_id'            => ['required', 'exists:students,id'],
            'course_id'             => ['required', 'exists:courses,id'],
            'subscription_id'       => ['required', 'exists:subscriptions,id'],
            // 'status'                => ['nullable' ],
            'amount'                => ['required', 'numeric', 'min:0'],
        ];
    }
}
