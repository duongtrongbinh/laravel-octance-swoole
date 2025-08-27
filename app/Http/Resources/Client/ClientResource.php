<?php

namespace App\Http\Resources\Client;

use App\Http\Resources\User\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClientResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'name' => $this->full_name,
            'email' => $this->email,
            'status' => $this->status,
            'company' => $this->company,
            'project_count' => $this->projects_count,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'description' => $this->description,
            'creator' => $this->whenLoaded('creator', function () {
                return UserResource::make($this->creator);
            }),
            'updater' => $this->whenLoaded('updater', function () {
                return UserResource::make($this->updater);
            }),
        ];
    }
}
