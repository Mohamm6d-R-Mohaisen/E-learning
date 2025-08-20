<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $operations = view('admin.subscriptions.sub.operations', ['instance' => $this])->render();
        $status = view('admin.subscriptions.sub.active', ['instance' => $this])->render();

        return [
            'id'            => $this->id,
            'name'          => $this->translateOrAny('name'),
            'status'        => $status,
            'created_at'    => $this->created_at->format('Y-m-d'),
            'operations'    => $operations,
        ];
    }
}
