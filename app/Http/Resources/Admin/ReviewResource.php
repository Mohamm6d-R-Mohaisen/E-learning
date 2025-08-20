<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $operations = view('admin.reviews.sub.operations', ['instance' => $this])->render();
        $status = view('admin.reviews.sub.active', ['instance' => $this])->render();
        $image = view('admin.reviews.sub.image', ['instance' => $this])->render();

        return [
            'id'                => $this->id,
            'status'            => $status,
            'image'             => $image,
            'created_at'    => $this->created_at->format('Y-m-d'),
            'operations'        => $operations,
        ];
    }
}
