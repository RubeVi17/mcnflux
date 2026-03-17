<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuotationResource extends JsonResource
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
            'folio' => $this->folio,
            'client' => $this->client ? [
                'id' => $this->client->id,
                'name' => $this->client->name,
                'email' => $this->client->email,
                'phone' => $this->client->phone,
                'address' => $this->client->address,
            ] : null,
            'vehicle' => $this->clientVehicle ? [
                'id' => $this->clientVehicle->id,
                'brand' => $this->clientVehicle->brand,
                'model' => $this->clientVehicle->model,
                'year' => $this->clientVehicle->year,
                'plate' => $this->clientVehicle->plate,
                'color' => $this->clientVehicle->color,
            ] : null,
            'work_order' => $this->work_order_id ? [
                'id' => $this->workOrder->id,
                'folio' => $this->workOrder->folio,
                'description' => $this->workOrder->description,
            ] : null,
            'notes' => $this->notes,
            'valid_until' => $this->valid_until ? $this->valid_until->toDateString() : null,
            'total' => $this->total,
            'items' => $this->items->map(function ($item) {
                return [
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'description' => $item->description,
                    'subtotal' => $item->subtotal,
                    'discount' => $item->discount,
                    'taxes' => $item->taxes,
                    'total' => $item->total,
                    'product_variant' => [
                        'sku' => $item->productVariant->sku,
                        'name' => $item->productVariant->name,
                        'is_service' => $item->productVariant->is_service ? true : false,
                    ],
                ];
            }),
            'created_by' => $this->createdBy ? [
                'id' => $this->createdBy->id,
                'name' => $this->createdBy->name,
                'email' => $this->createdBy->email,
            ] : null,
            'approved_at' => $this->approved_at ? $this->approved_at->toDateTimeString() : null,
            'status' => $this->status,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at->toDateTimeString(),
        ];
    }
}
