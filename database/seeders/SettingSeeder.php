<?php

namespace Database\Seeders;

use App\Components\Enums\SettingField;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public static function data()
    {
        return [
            [
                'id' => 1,
                'key' => 'emails',
                'type' => SettingField::INPUT->value,
                'group' => 'Email',
                'validation' => 'required',
                'is_public' => true
            ],
            [
                'id' => 2,
                'key' => 'uiUrl',
                'type' => SettingField::INPUT->value,
                'group' => 'General',
                'is_public' => true,
                'validation' => 'required|string',
                'created_at' => '2021-02-03 15:00:00',
                'updated_at' => '2021-02-03 15:00:00',
            ],
            [
                'id' => 3,
                'key' => 'select',
                'type' => SettingField::SELECT->value,
                'group' => 'Select',
                'value' => 'v1',
                'validation' => 'required|string',
                'options' => json_encode(['v1', 'v2', 'v3']),
                'is_public' => true,
                'created_at' => '2021-02-03 15:00:00',
                'updated_at' => '2021-02-03 15:00:00',
            ],
            [
                'id' => 4,
                'key' => 'multiselect',
                'type' => SettingField::MULTISELECT->value,
                'group' => 'Multiselect',
                'options' => json_encode(['v1', 'v2', 'v3']),
                'is_public' => true,
                'validation' => 'required|array',
                'created_at' => '2021-02-03 15:00:00',
                'updated_at' => '2021-02-03 15:00:00',
            ],
            [
                'id' => 5,
                'key' => 'switch',
                'type' => SettingField::SWITCH->value,
                'group' => 'Switch value',
                'value' => false,
                'is_public' => true,
                'validation' => 'required|boolean',
                'created_at' => '2021-02-03 15:00:00',
                'updated_at' => '2021-02-03 15:00:00',
            ],
            [
                'id' => 6,
                'key' => 'perPage',
                'type' => SettingField::INPUT->value,
                'group' => 'PerPage',
                'validation' => 'required|numeric',
                'is_public' => true
            ],
        ];
    }
}
