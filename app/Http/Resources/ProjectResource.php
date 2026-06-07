<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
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
            'project_name' => $this->project_name,
            'description' => $this->description,
            'status' => $this->status,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'progress_percentage' => $this->progress_percentage,
            'manager' =>
                $this->whenLoaded('manager', fn() => [
                        'id' => $this->manager?->id,
                        'name' => $this->manager?->name
                    ]
                ),
            'tasks_count' => $this->tasks_count,
            'created_at' => $this->created_at
        ];
    }
}
