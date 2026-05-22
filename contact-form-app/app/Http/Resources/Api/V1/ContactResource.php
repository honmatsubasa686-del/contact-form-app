<?php

namespace App\Http\Resources\Api\V1;
use App\Http\Resources\Api\V1\CategoryResource;
use App\Http\Resources\Api\V1\TagResource;

use Illuminate\Http\Resources\Json\JsonResource;

class ContactResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'gender' => $this->gender,
            'email' => $this->email,

            'category' => new CategoryResource($this->whenLoaded('category')),

            'tags' => TagResource::collection(
                $this->whenLoaded('tags')
            ),

            'created_at' => $this->created_at,
        ];
    }
}
