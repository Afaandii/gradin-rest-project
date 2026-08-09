<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourierResource extends JsonResource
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
            'full_name' => $this->full_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'vechile_type' => $this->vechile_type,
            'license_plate' => $this->license_plate,
            'level' => (int) $this->level,
            'rating' => $this->rating !== null ? (float) $this->rating : 0.00,
            'task_status' => $this->task_status ?? 'available',
            'courier_status' => $this->courier_status ?? 'active',
            'is_active' => (bool) $this->is_active,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
