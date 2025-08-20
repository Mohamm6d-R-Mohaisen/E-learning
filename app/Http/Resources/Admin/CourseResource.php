<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $operations = view('admin.courses.sub.operations', ['instance' => $this])->render();
        $status = view('admin.courses.sub.active', ['instance' => $this])->render();

        return [
            'id'            => $this->id,
            'slug'          => $this->slug,
            'status'        => $status,
            'name'          => '<a href="' . route('admin.lessons.index', ['course_id' => $this->id]) . '">' . $this->translateOrAny('name') . '</a>',
            'category'      => $this->category->name,
            'description'   => $this->description,
            'created_at'    => $this->created_at->format('Y-m-d'),
            'operations'    => $operations,
        ];
    }
}
