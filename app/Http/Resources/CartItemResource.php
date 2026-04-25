<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            // PRODUCT (matches ProductCard + Cart UI)
            'product' => [
                'id' => $this->product?->id,
                'name' => $this->product?->name,
                'slug' => $this->product?->slug,

                // safe image fallback
                'thumbnail' => $this->product?->thumbnail
                    ? asset('storage/' . $this->product->thumbnail)
                    : null,
            ],

            // VARIANT (iPhone only, accessories = null)
            'variant' => $this->variant ? [
                'id' => $this->variant->id,
                'sku' => $this->variant->sku,
                'price' => $this->variant->price,

                // Apple-style formatting
                'storage' => $this->variant->storage
                    ? $this->variant->storage . 'GB'
                    : null,

                'color' => $this->variant->color,
            ] : null,

            // CART DATA
            'quantity' => $this->quantity,

            // IMPORTANT: always use stored price snapshot
            'price' => $this->price,

            // computed subtotal (safe for frontend)
            'subtotal' => $this->price * $this->quantity,
        ];
    }
}
