<?php

namespace App\Domain\Setting;

use App\Foundation\QueryFilter\BaseQuery;
use Illuminate\Database\Eloquent\Model;
use ItDevgroup\LaravelSettingLite\Model\SettingModel;

class SettingQuery extends BaseQuery
{
    protected array $allowedFilters = [
        'id',
        'group',
        'query' => ['key', 'value']
    ];

    protected array $allowedSorts = ['group'];


    public function getSchema(): Model
    {
        return new SettingModel();
    }
}
