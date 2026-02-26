<?php

namespace App\Components\Enums;

enum SettingField: string
{
    case INPUT = 'input';
    case SWITCH = 'switch';
    case SELECT = 'select';
    case MULTISELECT = 'multiselect';
}
