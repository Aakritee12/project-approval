<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuditLogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'action'      => $this->action,
            'action_label'=> $this->action_label,
            'description' => $this->description,
            'ip_address'  => $this->ip_address,
            'created_at'  => $this->created_at->toIso8601String(),

            'user' => $this->whenLoaded('user', fn () => [
                'id'   => $this->user?->id,
                'name' => $this->user?->name ?? 'System',
            ]),

            'project' => $this->whenLoaded('project', fn () => $this->project ? [
                'id'    => $this->project->id,
                'title' => $this->project->title ?? 'Deleted Project',
            ] : null),
        ];
    }
}
