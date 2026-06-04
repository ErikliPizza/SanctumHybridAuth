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
            'phone' => $this->phone,
            'role' => RoleResource::make($this->whenLoaded('role')),
            'permissions' => PermissionResource::collection($this->whenLoaded('permissions')),
            'tfa' => $this->tfa,
            'status' => $this->status?->value,
            'status_label' => $this->status?->label(),
            'last_login_at' => $this->last_login_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
