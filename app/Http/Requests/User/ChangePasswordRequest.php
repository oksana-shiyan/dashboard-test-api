<?php

namespace App\Http\Requests\User;

use App\Components\Schema\User\ChangePasswordData;
use Illuminate\Foundation\Http\FormRequest;

class ChangePasswordRequest extends FormRequest
{
    public function rules()
    {
        return [
            'oldPassword' => 'required|string|min:8|max:30|current_password',
            'password' => 'required|string|min:8|max:30|different:oldPassword',
            'passwordConfirmation' => 'required|same:password',
        ];
    }

    public function data(): ChangePasswordData
    {
        return new ChangePasswordData($this->all());
    }
}
