<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CarResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->resource->id,
            'model'            => $this->resource->model,
            'comfort_category' => new ComfortCategoryResource($this->whenLoaded('comfortCategory')),
            'driver'           => new DriverResource($this->whenLoaded('driver')),
        ];
    }
}
