<?php

namespace App\Http\Requests\PaymentWay;

use App\Http\Requests\BaseRequest;
use Illuminate\Http\Request;

class UpdatePaymentWayRequest extends BaseRequest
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
            'status'                => ['nullable', 'in:0,1'],
            'name_ar'               => ['required', 'max:255'],
            'name_en'               => ['required', 'max:255'],
            'description_ar'        => ['required'],
            'description_en'        => ['required'],
        ];
    }
}
