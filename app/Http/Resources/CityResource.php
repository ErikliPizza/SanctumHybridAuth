<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CityResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'plate_code' => $this->plate_code,
            'name' => $this->name,
            'label' => "{$this->name} ({$this->plate_code})",
            'districts' => DistrictResource::collection($this->whenLoaded('districts')),
        ];
    }
}
