<?php

namespace App\Http\Resources;

use App\Support\ApiFormat;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DoctorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'full_name'        => $this->full_name,
            'description'      => $this->description,
            'specialty'        => $this->specialty,
            'experience_years' => (int) $this->experience_years,
            'cabinet'          => $this->cabinet,
            'accepts_online'   => ApiFormat::yesNo($this->accepts_online),
            'department'       => [
                'id'    => $this->department_id,
                'name'  => $this->whenLoaded('department', fn () => $this->department->name),
                'floor' => $this->whenLoaded('department', fn () => (int) $this->department->floor),
            ],
            'created_at'       => $this->created_at?->toIso8601String(),
        ];
    }
}
