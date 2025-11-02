<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RiderResource extends JsonResource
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
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => 'Rider', // We can hardcode the role for clarity
            'rider_id' => $this->riderProfile->rider_id,
            // 'profile' => [
            //     'rider_id' => $this->riderProfile->rider_id,
            //     'vehicle_type' => $this->riderProfile->vehicle_type,
            //     'plate_number' => $this->riderProfile->plate_number,
            //     'license_number' => $this->riderProfile->license_number,
            //     // We only include the overall status, not the granular details
            //     'verification_status' => $this->riderProfile->verification_status,
            // ],
        ];
    }
}
