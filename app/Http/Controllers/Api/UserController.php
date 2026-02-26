<?php

namespace App\Http\Controllers\Api;

use App\Components\Enums\Role;
use App\Domain\User\User;
use App\Domain\User\UserQuery;
use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Http\Requests\User\ChangePasswordRequest;
use App\Http\Requests\User\UserRequest;
use App\Http\Resources\ModelResource;
use App\Http\Resources\ModelResourceCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use ValueError;

class UserController extends Controller
{
    public function __construct(private UserQuery $query)
    {
    }

    public function index(IndexRequest $request): JsonResponse
    {
        $users = $this->query->getFiltered($request->filterWithPagination());

        return response()->json(['data' => new ModelResourceCollection($users)], Response::HTTP_OK);
    }

    public function user(Request $request): JsonResponse
    {
        return response()->json(new ModelResource($request->user()), Response::HTTP_OK);
    }

    public function show(User $user): JsonResponse
    {
        return response()->json(new ModelResource($user), Response::HTTP_OK);
    }

    public function update(User $user, UserRequest $request): JsonResponse
    {
        $user->email = $request->data()->email;
        $user->name = $request->data()->name;
        $user->save();

        return response()->json(new ModelResource($user), Response::HTTP_OK);
    }

    public function delete(User $user): JsonResponse
    {
        if ($user->role === Role::ADMIN->value) {
            throw new ValueError('Adin can\'t be removed');
        }
        $user->delete();

        return response()->json([], Response::HTTP_NO_CONTENT);
    }

    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = auth()->user();
        $user->password = Hash::make($request->password);
        $user->save();

        return response()->json(new ModelResource($user), Response::HTTP_OK);
    }
}
