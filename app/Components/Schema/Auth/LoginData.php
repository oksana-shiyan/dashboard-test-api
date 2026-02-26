<?php

namespace App\Components\Schema\Auth;

use App\Foundation\Data;

class LoginData extends Data
{
   public string $email;
   public string $password;
}
