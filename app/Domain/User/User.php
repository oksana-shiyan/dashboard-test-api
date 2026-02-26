<?php

namespace App\Domain\User;

use App\Components\Enums\Ability;
use App\Components\Enums\Role;
use App\Components\Enums\TokenName;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function token(): string
    {
        $ability = Ability::CLIENT_VIEW->value;

        if ($this->role === Role::ADMIN->value) {
            $ability = Ability::ADMIN_VIEW->value;
        }

        return $this->createToken(TokenName::API->value, [$ability])->plainTextToken;
    }
}
