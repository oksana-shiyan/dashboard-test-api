<?php

namespace App\Domain\User;

use App\Foundation\QueryFilter\BaseQuery;
use Illuminate\Database\Eloquent\Model;

class UserQuery extends BaseQuery
{
    protected array $allowedFilters = [
        'id',
        'email',
        'name',
        'query' => ['email', 'name']
    ];

    public function getSchema(): Model
    {
        return new User();
    }
}
