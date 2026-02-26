<?php

namespace App\Http\Resources;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection as BaseResourceCollection;

class ModelResourceCollection extends BaseResourceCollection
{
    /**
     * @param Request $request
     * @return array
     */
    public function toArray($request): array
    {
        if ($this->resource instanceof LengthAwarePaginator) {
            return $this->paginatedCollection();
        }

        return $this->resource->toArray();
    }

    private function paginatedCollection(): array
    {
        $data = [];

        foreach ($this->resource as $item) {
            $data[] = $item;
        }

        return [
            'data' => $data,
            'meta' => [
                'total' => $this->resource->total(),
                'perPage' => $this->resource->perPage(),
                'page' => $this->resource->currentPage(),
            ]
        ];
    }
}
