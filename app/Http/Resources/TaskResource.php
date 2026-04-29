<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->type->value,
            'status' => $this->status->value,
            'scheduled_datetime' => $this->scheduled_datetime?->toISOString(),
            'completed_at' => $this->completed_at?->toISOString(),
            'cage' => $this->whenLoaded('cage', fn () => [
                'id' => $this->cage->id,
                'name' => $this->cage->name,
            ]),
            'completed_by' => $this->whenLoaded('completedBy', fn () => $this->completedBy
                ? ['id' => $this->completedBy->id, 'name' => $this->completedBy->name]
                : null
            ),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
