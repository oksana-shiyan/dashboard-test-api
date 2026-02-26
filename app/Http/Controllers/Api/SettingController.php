<?php

namespace App\Http\Controllers\Api;

use App\Domain\Setting\SettingQuery;
use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Http\Resources\ModelResource;
use App\Http\Resources\ModelResourceCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use ItDevgroup\LaravelSettingLite\Model\SettingModel;

class SettingController extends Controller
{
    public function __construct(private SettingQuery $query)
    {
    }

    public function index(IndexRequest $request): JsonResponse
    {
        $settings = $this->query->getFiltered(array_merge($request->filterWithPagination(), ['sort' => 'group']));

        return response()->json(['data' => new ModelResourceCollection($settings)], Response::HTTP_OK);
    }

    public function groups(): JsonResponse
    {
        $groups = SettingModel::query()
            ->groupBy('group')
            ->orderBy('group', 'ASC')
            ->pluck('group')
            ->toArray();

        return response()->json(['data' => $groups], Response::HTTP_OK);
    }

    public function update(int $id, Request $request): JsonResponse
    {
        $setting = SettingModel::find($id);

        if ($setting->validation) {
            $this->validate($request, ['value' => $setting->validation]);
        }

        $setting->value = is_array($request->input('value')) ?
            json_encode($request->input('value')) :
            $request->input('value');
        $setting->is_public = (bool)$request->input('isPublic');
        $setting->save();

        return response()->json(new ModelResource($setting), Response::HTTP_OK);
    }
}
