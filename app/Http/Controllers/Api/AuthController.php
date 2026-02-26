<?php

namespace App\Http\Controllers\Api;

use App\Components\Enums\Role;
use App\Domain\User\User;
use App\Domain\User\UserQuery;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function __construct(private UserQuery $query)
    {
    }

    public function login(LoginRequest $request): JsonResponse
    {
        try {
        $data = $request->data();
        /** @var User $user */
        $user = $this->query->getBy('email', $data->email);

        if (!Hash::check($data->password, $user->password)) {
            throw new ModelNotFoundException();
        }

        if (!$user->email_verified_at && Hash::check($data->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => 'Email not verified'
            ]);
        }

        return response()->json(['accessToken' => $user->token()]);
        } catch (ModelNotFoundException $ex) {
            throw ValidationException::withMessages([
                'email' => 'Incorrect login or password'
            ]);
        }
    }

    public function loginAsAdmin(LoginRequest $request): JsonResponse
    {
        try {
            $data = $request->data();
            /** @var User $user */
            $user = $this->query->getBy('email', $data->email);

            if ($user->role !== Role::ADMIN->value) {
                throw new ModelNotFoundException();
            }

            if (!Hash::check($data->password, $user->password)) {
                throw new ModelNotFoundException();
            }

            if (!$user->email_verified_at && Hash::check($data->password, $user->password)) {
                throw ValidationException::withMessages([
                    'email' => 'Email not verified'
                ]);
            }
            return response()->json(['accessToken' => $user->token()]);
        } catch (ModelNotFoundException $ex) {
            return response()->json([], Response::HTTP_UNPROCESSABLE_ENTITY);
        }
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([], Response::HTTP_NO_CONTENT);
    }
}
