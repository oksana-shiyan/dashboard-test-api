<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class BaseRequest
 * @package App\Http\Requests
 */
class BaseIndexRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function filterWithPagination()
    {
        info(print_r([
            'page' => $this->get('page', ['page' => 1, 'perPage' => 20]),
            'filter' => $this->input('filter'),
            'sort' => $this->input('sort'),
            'includes' => $this->input('includes'),
            'fields' => $this->input('fields'),
        ],true));
        return [
            'page' => $this->get('page', ['page' => 1, 'perPage' => 20]),
            'filter' => $this->input('filter'),
            'sort' => $this->input('sort'),
            'includes' => $this->input('includes'),
            'fields' => $this->input('fields'),
        ];
    }
}
