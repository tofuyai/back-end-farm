<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HealthReportResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'condition' => $this->condition->value,
            'status' => $this->status->value,
            'notes' => $this->notes,
            'bird' => $this->whenLoaded('bird', fn () => [
                'id' => $this->bird->id,
                'code' => $this->bird->code,
            ]),
            'cage' => $this->whenLoaded('cage', fn () => [
                'id' => $this->cage->id,
                'name' => $this->cage->name,
            ]),
            'reporter' => $this->whenLoaded('reporter', fn () => [
                'id' => $this->reporter->id,
                'name' => $this->reporter->name,
            ]),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
