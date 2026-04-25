<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $items = $this->whenLoaded('items');

        return [
            'id' => $this->id,

            // Cart items (frontend expects array)
            'items' => CartItemResource::collection($items),

            // Safe total calculation (no DB dependency)
            'total' => $items
                ? $items->sum(fn ($item) => $item->price * $item->quantity)
                : 0,

            // Optional metadata (useful for UI badge)
            'items_count' => $items ? $items->sum('quantity') : 0,
        ];
    }
}
