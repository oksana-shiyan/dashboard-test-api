<?php

namespace App\Foundation\QueryFilter;

class ParamData
{
    public function __construct(
        public ?array $filter = [],
        public ?array $sort = null,
        public ?array $page = null,
        public ?array $includes = null,
        public ?array $fields = null,
    ) {}

    public function preparedData(): array
    {
        $data = [];

        if (!empty($this->filter)) {
            $data['filter'] = $this->filter;
        }

        if (!empty($this->sort)) {
            $data['sort'] = $this->sort;
        }

        if (!empty($this->includes)) {
            $data['include'] = $this->includes;
        }

        if (!empty($this->fields)) {
            $data['fields'] = $this->fields;
        }

        return $data;
    }
}
