<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class SliderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $operations = view('admin.sliders.sub.operations', ['instance' => $this])->render();

        return [
            'id'            => $this->id,
            'first_text'    => $this->first_text,
            'second_text'   => $this->second_text,
            'operations'    => $operations,
        ];
    }
}
