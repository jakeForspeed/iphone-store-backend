<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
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
            'name' => $this->name,
            'slug' => $this->slug,
            'brand' => $this->brand,
            'description' => $this->description,
            'base_price' => $this->base_price,
            'thumbnail' => $this->thumbnail ? asset('storage/' . $this->thumbnail) : null,

            'category' => $this->category?->name,

            // SAFE LOADING (NO CRASH IF NOT LOADED)
            'variants' => $this->whenLoaded('variants', function () {
                return $this->variants->map(fn ($v) => [
                    'id' => $v->id,
                    'sku' => $v->sku,
                    'price' => $v->price,
                    'stock' => $v->stock,
                    'color' => $v->color,
                    'storage' => $v->storage,
                ]);
            }),

            'specs' => $this->whenLoaded('specs', function () {
                return $this->specs->map(fn ($s) => [
                    'key' => $s->key,
                    'value' => $s->value,
                ]);
            }),

            'images' => $this->whenLoaded('images', function () {
                return $this->images->map(fn ($img) => $img->url);
            }),

            'created_at' => $this->created_at,
        ];
    }
}
