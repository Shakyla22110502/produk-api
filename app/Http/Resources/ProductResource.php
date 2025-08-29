<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'code'        => $this->code,

            // category_id untuk form edit
            'category_id' => $this->category_id,

            // detail category (jika relasi diload)
            'category'    => $this->whenLoaded('category', function () {
                return [
                    'id'   => $this->category->id ?? null,
                    'name' => $this->category->name ?? null,
                ];
            }),

            'is_active'   => (bool) $this->is_active,

            // perbaikan URL gambar
            'img_url'     => $this->when($this->img_url, function () {
                $path = $this->img_url;

                // kalau sudah URL penuh
                if (str_starts_with($path, 'http')) {
                    return $path;
                }

                // kalau sudah ada /storage
                if (str_starts_with($path, '/storage')) {
                    return asset($path);
                }

                // kalau masih images/... simpanan dari DB
                if (str_starts_with($path, 'images/')) {
                    return asset('storage/' . $path);
                }

                // fallback umum
                return asset('storage/' . ltrim($path, '/'));
            }),

            // relasi user creator
            'created_by'  => $this->whenLoaded('creator', function () {
                return [
                    'id'   => $this->creator->id ?? null,
                    'name' => $this->creator->name ?? null,
                ];
            }, $this->user_created_id),

            'created_at'  => optional($this->created_at)->toDateTimeString(),
            'updated_at'  => optional($this->updated_at)->toDateTimeString(),
        ];
    }
}
