<?php

namespace App\Components\Enums;

enum Ability: string
{
    case CLIENT_VIEW = 'client:view';
    case ADMIN_VIEW = 'admin:view';
}
