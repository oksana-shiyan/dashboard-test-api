<?php

namespace App\Foundation\QueryFilter;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminatech\DataProvider\DataProvider;
use Symfony\Component\HttpFoundation\Request as RequestBase;

abstract class BaseQuery implements QueryInterface
{
    protected Model $schema;
    protected array $defaultIncludes = [];
    protected string $defaultSorts = 'id';
    protected array $allowedFilters = [];
    protected array $allowedSorts = ['id'];
    protected array $allowIncludes = [];
    protected array $allowFields = [];
    protected DataProvider $dataProvider;

    public function __construct()
    {
        $this->schema = $this->getSchema();
        $this->dataProvider = DataProvider::new($this->query());
    }

    public function query(): Builder
    {
        return $this->schema->newQuery();
    }

    public function dataProvider(): DataProvider
    {
        return $this->dataProvider;
    }

    public function get(string $id, ?array $with = null): Model
    {
        if ($with === null) {
            $with = $this->defaultIncludes;
        }

        return $this->query()->with($with)->findOrFail($id);
    }

    public function getBy(string $field, mixed $value, ?array $with = null): Model
    {
        if ($with === null) {
            $with = $this->defaultIncludes;
        }

        return $this->query()->with($with)->where($field, $value)->firstOrFail();
    }


    public function all(?array $with = null): Collection
    {
        if ($with === null) {
            $with = $this->defaultIncludes;
        }

        return $this->query()->with($with)->get();
    }


    public function getFiltered(Request|iterable|null $request = []): LengthAwarePaginator|Collection
    {
        $params = $this->extractParam($request);

        $builder = $this->dataProvider
            ->fields($params->fields)
            ->filters($this->allowedFilters)
            ->includes($params->includes)
            ->sort($this->allowedSorts)
            ->sortDefault($this->defaultSorts)
            ->prepare($params->preparedData());

        if ($params->page) {
            return $this->dataProvider->getPagination()->paginate($builder, $params->page);
        }

        return $builder->get();
    }

    private function extractParam(Request|iterable $request): ParamData
    {
        $params = $request instanceof RequestBase ? $request->query->all() : $request;

        return new ParamData(
            $params['filter'] ?? null,
            $this->getSort($params['sort'] ?? null),
            $params['page'] ?? null,
            $this->getIncludes($params['includes'] ?? null),
            $this->getFields($params['fields'] ?? null)
        );
    }

    private function getSort(?string $sort): ?array
    {
        return $sort ? explode(',', $sort) : null;
    }

    private function getIncludes(?string $includes): ?array
    {
        return $includes ? array_intersect($this->allowIncludes, explode(',', $includes)) : $this->defaultIncludes;
    }

    private function getFields(?string $fields): ?array
    {
        return $fields ? array_intersect($this->allowFields, explode(',', $fields)) : $this->allowFields;
    }
}
