<?php

namespace App\Http\Requests\Auth;

use App\Components\Schema\Auth\LoginData;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class SpotRateUpdateRequest
 * @package App\Http\Requests\SpotRate
 */
class LoginRequest extends FormRequest
{
    public function rules()
    {
        return [
            'email' => 'required|email',
            'password' => 'required'
        ];
    }

    /**
     * @throws LoginData
     */
    public function data(): LoginData
    {
        return new LoginData($this->all());
    }
}
