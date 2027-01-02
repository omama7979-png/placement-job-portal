<?php

namespace App\Http\Resources;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Application
 */
class ApplicationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'cover_letter' => $this->cover_letter,
            'applied_at' => $this->applied_at,
            'opportunity' => $this->whenLoaded('opportunity', fn () => [
                'id' => $this->opportunity?->id,
                'title' => $this->opportunity?->title,
                'company' => $this->opportunity?->company?->name,
            ]),
            'candidate' => $this->whenLoaded('candidateProfile', fn () => [
                'id' => $this->candidateProfile?->id,
                'headline' => $this->candidateProfile?->headline,
                'location' => $this->candidateProfile?->location,
            ]),
        ];
    }
}
