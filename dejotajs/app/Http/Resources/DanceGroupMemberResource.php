<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DanceGroupMemberResource extends JsonResource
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
            'status' => $this->status,
            'role' => $this->role,

            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'surname' => $this->user->surname,
                'email' => $this->user->email,
                'phone_number' => $this->user->phone_number,
            ],

            'dance_group' => [
                'id' => $this->danceGroup->id,
                'name' => $this->danceGroup->name,
                'status' => $this->danceGroup->status,
            ],

            'age_group' => [
                'id' => $this->ageGroup?->id,
                'name' => $this->ageGroup?->name,
                'age_group' => $this->ageGroup?->age_group
            ]
        ];
    }
}
