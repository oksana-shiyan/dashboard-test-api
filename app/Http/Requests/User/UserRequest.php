<?php

namespace App\Http\Requests\User;

use App\Components\Schema\User\UserData;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class SpotRateUpdateRequest
 * @package App\Http\Requests\SpotRate
 */
class UserRequest extends FormRequest
{
    public function rules()
    {
        return [
            'email' => 'required|email',
            'name' => 'nullable|string'
        ];
    }

    /**
     * @throws UserData
     */
    public function data(): UserData
    {
        return new UserData($this->all());
    }
}
