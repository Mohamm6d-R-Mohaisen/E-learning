<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $operations = view('admin.messages.sub.operations', ['instance' => $this])->render();
        // $preview = view('admin.messages.sub.students', ['instance' => $this])->render();

        return [
            'id'            => $this->id,
            'title'       => $this->title,
            'body'          => $this->body,
            // 'students'      => $students,
            'created_at'    => $this->created_at->format('Y-m-d'),
            'operations'    => $operations,
        ];
    }
}
