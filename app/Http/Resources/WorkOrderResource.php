<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkOrderResource extends JsonResource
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
            'description' => $this->description,
            'started_at' => $this->started_at,
            'finished_at' => $this->finished_at,
            'status' => $this->status,
            'mileage' => $this->mileage,
            'client' => $this->client,
            'vehicle' => $this->vehicle,
            'employee' => $this->employee,
            'items' => $this->items->map(function ($item) {
                return [
                    'sku' => $item->productVariant->sku,
                    'name' => $item->productVariant->name,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'subtotal' => $item->quantity * $item->unit_price,
                    'type' => $item->type,
                ];
            }),
            'photos' => MediaResource::collection($this->getMedia('work_order_photos')),
        ];
    }
}
