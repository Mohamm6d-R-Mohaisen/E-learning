<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $operations = view('admin.pages.sub.operations', ['instance' => $this])->render();

        return [
            'id'            => $this->id,
            'name'       => $this->name,
            'updated_at'       => $this->updated_at->format('d-m-Y'),
            'operations'    => $operations,
        ];
    }
}
