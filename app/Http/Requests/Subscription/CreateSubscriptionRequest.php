<?php

namespace App\Http\Requests\Subscription;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

use Illuminate\Contracts\Validation\Validator;

class CreateSubscriptionRequest extends BaseRequest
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
            'name_ar'           => ['required'],
            'code'              => ['required'],
            'payments_number'   => ['nullable'],
            'tag_image'         => ['required', 'image', 'mimes:jpeg,png,jpg,gif'],
        ];
    }
}