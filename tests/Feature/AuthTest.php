<?php

namespace Tests\Feature;

use App\Domain\User\User;
use Illuminate\Http\Response;
use Laravel\Sanctum\PersonalAccessToken;
use Tests\TestCase;

class AuthTest extends TestCase
{
    protected function tearDown(): void
    {
        User::query()->delete();
        PersonalAccessToken::query()->delete();
        parent::tearDown();
    }

    public function testLoginSuccess(): void
    {
        User::factory()->create(['email' => 'test@email.com']);
        $response = $this->post('/api/login',
            [
                'email' => 'test@email.com',
                'password' => 'password'
            ]
        );
        $response->assertStatus(200);

        $token= PersonalAccessToken::findToken($response->json('accessToken'));
        $this->assertNotNull($token);
    }

    public function testLoginErrorIncorrectPassword(): void
    {
        User::factory()->create(['email' => 'test@email.com']);
        $response = $this->post('/api/login',
            [
                'email' => 'test@email.com',
                'password' => 'foo'
            ]
        );
        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    public function testLoginErrorIncorrectEmail(): void
    {
        User::factory()->create(['email' => 'test@email.com']);
        $response = $this->post('/api/login',
            [
                'email' => 'test22@email.com',
                'password' => 'password'
            ]
        );
        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    public function testLogoutError(): void
    {
        User::factory()->create(['email' => 'test@email.com']);
        $response = $this->post('/api/login',
            [
                'email' => 'test@email.com',
                'password' => 'password'
            ]
        );
        $response->assertStatus(200);

        $token = $response->json('accessToken');

        $response = $this->post(
            '/api/logout',
            [],
            [
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '.$token
            ]);
        $response->assertStatus(Response::HTTP_NO_CONTENT);

        $actual = PersonalAccessToken::findToken($token);
        $this->assertNull($actual);
    }
}
