<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class GuestQuestionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $operations = view('admin.guest_questions.sub.operations', ['instance' => $this])->render();
        $status = view('admin.guest_questions.sub.active', ['instance' => $this])->render();

        return [
            'id'            => $this->id,
            'question'      => $this->question,
            'answer'        => $this->answer,
            'status'        => $status,
            'operations'    => $operations,
        ];
    }
}
