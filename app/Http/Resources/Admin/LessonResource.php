<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class LessonResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $operations = view('admin.lessons.sub.operations', ['instance' => $this])->render();
        $status = view('admin.lessons.sub.active', ['instance' => $this])->render();

        return [
            'id'            => $this->id,
            'slug'          => $this->slug,
            'status'        => $status,
            'name'          => $this->translateOrAny('name'),
            'course'        => $this->course->name,
            // 'description'   => $this->description,
            'created_at'    => $this->created_at->format('Y-m-d'),
            'operations'    => $operations,
        ];
    }
}
