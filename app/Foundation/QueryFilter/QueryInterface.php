<?php

namespace App\Foundation\QueryFilter;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminatech\DataProvider\DataProvider;

interface QueryInterface
{
    public function query(): Builder;
    public function get(string $id, ?array $with = null): Model;
    public function getBy(string $field, $value, ?array $with = null): Model;
    public function all(?array $with = null): Collection;
    public function getFiltered(Request|iterable|null $request = []): LengthAwarePaginator|Collection;
    public function getSchema(): Model;
    public function dataProvider(): DataProvider;
}
