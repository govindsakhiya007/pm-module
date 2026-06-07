<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

use Illuminate\Routing\Middleware\ThrottleRequests;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
// use Throwable;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        api: __DIR__.'/../routes/api.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Global Middleware
        $middleware->append([
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        ]);

        // Route Middleware
        $middleware->alias([
            'auth:sanctum' => EnsureFrontendRequestsAreStateful::class,
            'throttle' => ThrottleRequests::class
        ]);

    })
    ->withEvents(
        discover: [
            __DIR__.'/../app/Listeners',
        ],
    )
    ->withExceptions(function (Exceptions $exceptions): void {
        /*
        |--------------------------------------------------------------------------
        | Validation Exception
        |--------------------------------------------------------------------------
        */
        $exceptions->render(
            function (
                ValidationException $exception,
                Request $request
            ) {

                if (! $request->expectsJson()) {
                    return null;
                }

                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors' => $exception->errors(),
                ], Response::HTTP_UNPROCESSABLE_ENTITY);
            }
        );

        /*
        |--------------------------------------------------------------------------
        | Model Not Found
        |--------------------------------------------------------------------------
        */
        $exceptions->render(
            function (
                ModelNotFoundException $exception,
                Request $request
            ) {

                if (! $request->expectsJson()) {
                    return null;
                }

                return response()->json([
                    'success' => false,
                    'message' => 'Resource not found.',
                ], Response::HTTP_NOT_FOUND);
            }
        );

        /*
        |--------------------------------------------------------------------------
        | Route Not Found
        |--------------------------------------------------------------------------
        */
        $exceptions->render(
            function (
                NotFoundHttpException $exception,
                Request $request
            ) {

                if (! $request->expectsJson()) {
                    return null;
                }

                return response()->json([
                    'success' => false,
                    'message' => 'Endpoint not found.',
                ], Response::HTTP_NOT_FOUND);
            }
        );

        /*
        |--------------------------------------------------------------------------
        | Authentication
        |--------------------------------------------------------------------------
        */
        $exceptions->render(
            function (
                AuthenticationException $exception,
                Request $request
            ) {

                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated.',
                ], Response::HTTP_UNAUTHORIZED);
            }
        );

        /*
        |--------------------------------------------------------------------------
        | Authorization
        |--------------------------------------------------------------------------
        */
        $exceptions->render(
            function (
                AuthorizationException $exception,
                Request $request
            ) {

                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized action.',
                ], Response::HTTP_FORBIDDEN);
            }
        );

        /*
        |--------------------------------------------------------------------------
        | Database Errors
        |--------------------------------------------------------------------------
        */
        $exceptions->render(
            function (
                QueryException $exception,
                Request $request
            ) {

                report($exception);

                return response()->json([
                    'success' => false,
                    'message' => 'Database error occurred.',
                ], Response::HTTP_INTERNAL_SERVER_ERROR);
            }
        );

        /*
        |--------------------------------------------------------------------------
        | Catch All Throwable
        |--------------------------------------------------------------------------
        */

        $exceptions->render(
            function (
                Throwable $exception,
                Request $request
            ) {
                report($exception);

                return response()->json([
                    'success' => false,
                    'message' =>
                        app()->environment(
                            'production'
                        )
                        ? 'Internal server error.'
                        : $exception->getMessage(),
                ], Response::HTTP_INTERNAL_SERVER_ERROR);
            }
        );
    })->create();
