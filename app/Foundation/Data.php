<?php

namespace App\Foundation;

use ReflectionClass;
use ReflectionProperty;

abstract class Data
{
    public function __construct(array $parameters = [])
    {
        $class = new ReflectionClass(static::class);

        foreach ($class->getProperties(ReflectionProperty::IS_PUBLIC) as $reflectionProperty) {
            $field = $reflectionProperty->getName();
            $value = array_key_exists($field, $parameters) ? $parameters[$field] : null;
            $this->{$field} = $value;
        }
    }

    public function toArray(): array
    {
        $data = [];
        $class = new ReflectionClass(static::class);

        foreach ($class->getProperties(ReflectionProperty::IS_PUBLIC) as $reflectionProperty) {
            $field = $reflectionProperty->getName();
            $data[$field] = $this->{$field};
        }

        return $data;
    }
}
