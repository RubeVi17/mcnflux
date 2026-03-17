<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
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
            'uuid' => $this->uuid,
            'url' => route('media.show', ['media' => $this->uuid]),
            'thumb' => route('media.show', ['media' => $this->uuid, 'conversion' => 'thumb']),
            'preview' => route('media.show', ['media' => $this->uuid, 'conversion' => 'preview']),
            'download' => route('media.download', ['media' => $this->uuid]),
            'custom_properties' => $this->custom_properties,
            'name' => $this->file_name,
            'size' => $this->size,
            'uploaded_at' => $this->created_at,
        ];
    }
}
