<?php

namespace Database\Seeders;

use App\Components\Enums\Role;
use App\Domain\User\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        User::factory()->create(['role' => Role::ADMIN->value, 'email' => 'admin@it-devgroup.com']);
        User::factory()->count(30)->create();
    }
}
