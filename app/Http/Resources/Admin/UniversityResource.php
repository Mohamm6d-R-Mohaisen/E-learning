<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class UniversityResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $operations = view('admin.universities.sub.operations', ['instance' => $this])->render();
        $status = view('admin.universities.sub.active', ['instance' => $this])->render();

        return [
            'id'            => $this->id,
            'name'          => $this->name,
            'status'        => $status,
            'operations'    => $operations,
        ];
    }
}
