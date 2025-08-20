<?php

namespace App\Http\Requests\Course;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

use Illuminate\Contracts\Validation\Validator;

class CreateCourseRequest extends BaseRequest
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
            // 'slug'                  => ['required', 'max:255'],
            'duration'              => ['required', 'integer'],
            'image'                 => ['required', 'image', 'mimes:jpeg,png,jpg,gif'],
            'instructor_id'         => ['required', 'exists:instructors,id'],
            'introduction_video'    => ['nullable', 'max:255'],
            'status'                => ['nullable', 'in:0,1'],
            'name_ar'               => ['required', 'max:255'],
            // 'name_en'               => ['required_if:name_ar,==,null', 'max:255'],
            'category_id'           => ['required', 'exists:categories,id'],
            'university_id'         => ['nullable', 'exists:universities,id'],
            'description_ar'        => ['required'],
            // 'description_en'        => ['required_if:description_ar,==,null'],
            'course_result_desc_ar' => ['required'],
            // 'course_result_desc_en' => ['required_if:course_result_desc_ar,==,null'],
            'subscriptions.*.price' => ['required', 'numeric', 'min:0'],
            'subscriptions.*.description' => ['required', 'string']
        ];
    }
}