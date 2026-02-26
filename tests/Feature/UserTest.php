<?php

namespace Tests\Feature;

use App\Components\Enums\Ability;
use App\Components\Enums\Role;
use App\Domain\User\User;
use Illuminate\Http\Response;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class UserTest extends TestCase
{
    protected function tearDown(): void
    {
        User::query()->delete();
        parent::tearDown();
    }

    public function testFetchUserSuccess(): void
    {
        $user = User::factory()->create(['email' => 'test@email.com']);
        Sanctum::actingAs($user);
        $response = $this->get('/api/user',
            [
                'email' => 'test@email.com',
                'password' => 'password'
            ]
        );
        $response->assertStatus(200);
        $response->assertJson([
            'id' => $user->id,
            'attributes' => [
                'name' => $user->name,
                'email' => $user->email,
                'emailVerifiedAt' => $user->email_verified_at,
                'role' => $user->role,
                'updatedAt' => $user->updated_at,
                'createdAt' => $user->created_at,
            ]
        ]);
    }

    public function testFetchUserListSuccess(): void
    {
        $admin = User::factory()->create(['email' => 'test@email.com', 'role' => Role::ADMIN->value]);
        User::factory()->count(10)->create();
        Sanctum::actingAs($admin, [Ability::ADMIN_VIEW->value]);
        $response = $this->get('/api/users',
            [
                'email' => 'test@email.com',
                'password' => 'password'
            ]
        );
        $response->assertStatus(200);
    }

    public function testFetchUserListForbidden(): void
    {
        $admin = User::factory()->create(['email' => 'test@email.com', 'role' => Role::ADMIN->value]);
        User::factory()->count(10)->create();
        Sanctum::actingAs($admin, [Ability::CLIENT_VIEW->value]);
        $response = $this->get('/api/users',
            [
                'email' => 'test@email.com',
                'password' => 'password'
            ]
        );
        $response->assertStatus(Response::HTTP_FORBIDDEN);
    }

    public function testShowUser(): void
    {
        $admin = User::factory()->create(['email' => 'test@email.com', 'role' => Role::ADMIN->value]);
        $user = User::factory()->create();
        Sanctum::actingAs($admin, [Ability::ADMIN_VIEW->value]);
        $response = $this->get('/api/users/' . $user->id);
        $response->assertStatus(Response::HTTP_OK);
    }

    public function testUpdateUser(): void
    {
        $admin = User::factory()->create(['email' => 'test@email.com', 'role' => Role::ADMIN->value]);
        $user = User::factory()->create(['email' => 'foo@bar.com']);
        Sanctum::actingAs($admin, [Ability::ADMIN_VIEW->value]);
        $response = $this->put('/api/users/' . $user->id, ['email' => 'bar@bar.com', 'name' => 'Foo Bar']);
        $response->assertStatus(Response::HTTP_OK);

        $actual = User::find($user->id);
        $this->assertEquals( 'bar@bar.com', $actual->email);
        $this->assertEquals( 'Foo Bar', $actual->name);
    }
}
