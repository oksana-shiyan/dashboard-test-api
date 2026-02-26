<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use \App\Foundation\Traits\CamelCase;

class ModelResource extends JsonResource
{
    use CamelCase;
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'attributes' => $this->toCamelCaseAttributesArray($this->resource)
        ];
    }
}
