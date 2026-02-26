<?php

namespace Tests\Feature;

use App\Components\Enums\Ability;
use App\Components\Enums\Role;
use App\Components\Enums\SettingField;
use App\Domain\User\User;
use Illuminate\Support\Facades\Artisan;
use ItDevgroup\LaravelSettingLite\Model\SettingModel;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SettingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Artisan::call('setting:sync');
    }

    protected function tearDown(): void
    {
        SettingModel::query()->delete();
        parent::tearDown();
    }

    public function testFetchSettingsSuccess(): void
    {
        $user = User::factory()->create(['email' => 'test@email.com', 'role' => Role::ADMIN->value]);
        Sanctum::actingAs($user, [Ability::ADMIN_VIEW->value]);
        $response = $this->get('/api/settings');
        $response->assertJsonCount(6, 'data');
        $response->assertStatus(200);

        $response = $this->get("/api/settings?filter[group]=select");
        $response->assertJsonCount(2, 'data');
        $response->assertStatus(200);

        $response = $this->get("/api/settings?filter[query]=emai");
        $response->assertJsonCount(1, 'data');
        $response->assertStatus(200);
    }

    public function testGroupsSettingsSuccess(): void
    {
        $user = User::factory()->create(['email' => 'test@email.com', 'role' => Role::ADMIN->value]);
        Sanctum::actingAs($user, [Ability::ADMIN_VIEW->value]);
        $response = $this->get('/api/settings/groups');
        $response->assertStatus(200);
    }

    public function testSettingsUpdateSuccess(): void
    {
        $user = User::factory()->create(['email' => 'test@email.com', 'role' => Role::ADMIN->value]);
        Sanctum::actingAs($user, [Ability::ADMIN_VIEW->value]);
        $response = $this->put('/api/settings/1', ['value' => 'foo']);
        $response->assertStatus(200);

        $actual = SettingModel::find(1);
        $this->assertEquals('foo', $actual->value);
    }

    public function testSettingsUpdateValidationCheck(): void
    {
        $user = User::factory()->create(['email' => 'test@email.com', 'role' => Role::ADMIN->value]);
        Sanctum::actingAs($user, [Ability::ADMIN_VIEW->value]);
        $setting = new SettingModel([
            'key' => 'foo',
            'value' => 1,
            'type' => SettingField::INPUT->value
        ]);
        $setting->validation = 'required|numeric';
        $setting->save();

        $response = $this->put('/api/settings/'. $setting->id, ['value' => 'foo']);
        $response->assertStatus(422);

        $response = $this->put('/api/settings/'. $setting->id, ['value' => '']);
        $response->assertStatus(422);

        $response = $this->put('/api/settings/'. $setting->id, ['value' => 3]);
        $response->assertStatus(200);
    }

    public function testSettingsUpdateArrayValue(): void
    {
        $user = User::factory()->create(['email' => 'test@email.com', 'role' => Role::ADMIN->value]);
        Sanctum::actingAs($user, [Ability::ADMIN_VIEW->value]);
        $setting = new SettingModel([
            'key' => 'foo',
            'value' => 1,
            'type' => SettingField::INPUT->value
        ]);
        $setting->validation = 'required|array';
        $setting->save();

        $response = $this->put('/api/settings/'. $setting->id, ['value' => 'foo']);
        $response->assertStatus(422);

        $response = $this->put('/api/settings/'. $setting->id, ['value' => ['v1', 'v2']]);
        $response->assertStatus(200);

        $actual = SettingModel::find($setting->id);
        $this->assertEquals(json_encode(['v1', 'v2']), $actual->value);
    }
}
