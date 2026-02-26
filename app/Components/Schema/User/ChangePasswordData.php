<?php

namespace App\Components\Schema\User;

use App\Foundation\Data;

class ChangePasswordData extends Data
{
   public string $oldPassword;
   public string $password;
}
