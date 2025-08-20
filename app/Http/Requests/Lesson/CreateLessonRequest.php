<?php

namespace App\Http\Requests\Lesson;

use App\Http\Requests\BaseRequest;

class CreateLessonRequest extends BaseRequest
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
            // 'slug'              => ['required', 'max:255'],
            'position'          => ['nullable'],
            'is_free'           => ['nullable'],
            'video'             => ['required'],
            'status'            => ['nullable', 'in:0,1'],
            'name_ar'           => ['required', 'max:255'],
            // 'name_en'           => ['required', 'max:255'],
            'chapter'           => ['required', 'integer'],
            'course_id'         => ['required', 'exists:courses,id'],
            // 'description_ar'    => ['required'],
            // 'description_en'    => ['required'],
        ];
    }
}