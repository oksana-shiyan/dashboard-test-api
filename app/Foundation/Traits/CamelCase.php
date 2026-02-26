<?php

namespace App\Foundation\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait CamelCase
{
    public function toCamelCaseAttributesArray(Model $model): array
    {
        $fields = $model->getAttributes();
        $data = [];

        foreach ($fields as $key => $value) {
            if (in_array($key, $model->getHidden()) || $key === 'id') {
                continue;
            }

            $data[Str::camel($key)] = $value;
        }

        return $data;
    }
}
