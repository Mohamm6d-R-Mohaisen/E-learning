<?php

namespace App\Http\Requests\SubscriptionFeature;

use App\Http\Requests\BaseRequest;
use Illuminate\Http\Request;

class UpdateSubscriptionFeatureRequest extends BaseRequest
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
            'subscription_id'       => ['required'],
            'name_ar'              => ['required'],
        ];
    }
}
