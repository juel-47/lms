<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'status' => $this->status,
            'avatar_url' => $this->profile?->avatar ? asset('storage/' . $this->profile->avatar) : null,
            'timezone' => $this->timezone,
            'last_login_at' => $this->last_login_at,
            'created_at' => $this->created_at,
            'profile' => $this->whenLoaded('profile'),
        ];
    }
}
