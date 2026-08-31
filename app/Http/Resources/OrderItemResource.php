<?php

namespace App\Http\Resources;

use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin OrderItem
 */
class OrderItemResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'grocery_item_id' => $this->grocery_item_id,
            'name' => $this->whenLoaded('groceryItem', fn () => $this->groceryItem?->name),
            'unit' => $this->whenLoaded('groceryItem', fn () => $this->groceryItem?->unit),
            'quantity' => $this->quantity,
            'unit_price' => (string) $this->unit_price,
            'subtotal' => (string) $this->subtotal,
        ];
    }
}
