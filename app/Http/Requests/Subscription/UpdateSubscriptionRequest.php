<?php

namespace App\Http\Requests\Subscription;

use App\Http\Requests\BaseRequest;
use Illuminate\Http\Request;

class UpdateSubscriptionRequest extends BaseRequest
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
            'code'              => ['required'],
            'payments_number'   => ['nullable'],
            'tag_image'         => ['image', 'mimes:jpeg,png,jpg,gif'],
        ];
    }
}
