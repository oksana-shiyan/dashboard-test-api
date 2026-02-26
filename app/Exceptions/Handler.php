<?php

namespace App\Exceptions;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register()
    {
//        $this->renderable(function (ForbiddenException $e) {
//            return response()->json([
//                'errors' => [
//                    [
//                        'status' => Response::HTTP_FORBIDDEN,
//                        'detail' => 'Forbidden',
//                    ]
//                ]
//            ], Response::HTTP_FORBIDDEN);
//        });

        $this->renderable(function (ModelNotFoundException $e) {
            return response()->json([
                'errors' => [
                    [
                        'status' => Response::HTTP_NOT_FOUND,
                        'detail' => 'Model not found',
                    ]
                ]
            ], Response::HTTP_NOT_FOUND);
        });

        $this->renderable(function (NotFoundHttpException $e, Request $request) {
            return response()->json([
                'errors' => [
                    [
                        'status' => Response::HTTP_NOT_FOUND,
                        'detail' => 'Route not found',
                    ]
                ]
            ], Response::HTTP_NOT_FOUND);
        });

        $this->renderable(function (ValidationException $e, Request $request) {
            $validation['message'] = trans('validation.error.msg');

            foreach ($e->validator->errors()->getMessages() as $key => $error) {
                $validation['errors'][$key] = implode(', ', $error);
            }

            return response()->json($validation, Response::HTTP_UNPROCESSABLE_ENTITY);
        });
    }
}
