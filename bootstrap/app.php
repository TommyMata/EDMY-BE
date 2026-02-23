<?php

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Exception\RouteNotFoundException;

(new \Bugsnag\BugsnagLaravel\OomBootstrapper())->bootstrap();

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        commands: __DIR__ . '/../routes/console.php',
        channels: __DIR__ . '/../routes/channels.php',
        using: function () {
            // API Routes
            Route::middleware('api')
                ->prefix('api')
                ->name('api.')
                ->group(base_path('routes/api.php'));

            // Web Routes
            Route::middleware('web')
                ->name('web.')
                ->group(base_path('routes/web.php'));
        },
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Add security headers to all responses
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);

        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'crawler.detection' => \App\Http\Middleware\CrawlerDetectionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (Throwable $e, Request $request) {
            // If the route or endpoint does not exist:
            // - For login-related issues in routes, return a 401 Unauthorized.
            // - Otherwise, return a generic 404 Not Found.

            if ($e instanceof AuthenticationException) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated. Please login to continue.',
                ], 401);
            }

            if (
                $e instanceof RouteNotFoundException ||
                ($e instanceof NotFoundHttpException && $e->getPrevious() === null)
            ) {
                if ($e instanceof RouteNotFoundException && str_contains($e->getMessage(), 'login')) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Unauthorized',
                    ], 401);
                }
                return response()->json([
                    'success' => false,
                    'message' => 'Endpoint not found.',
                ], 404);
            }

            // If the input data fails validation, return a 400 Bad Request with error details.
            if ($e instanceof ValidationException) {
                return response()->json([
                    'success' => false,
                    'message' => 'Endpoint validation fails.',
                    'errors' => $e->errors(),
                ], 400);
            }

            // If the user is authenticated but lacks proper permissions, return a 403 Forbidden.
            if (
                $e instanceof AccessDeniedHttpException &&
                $e->getPrevious() instanceof AuthorizationException
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access.',
                ], 403);
            }

            // If a requested model (e.g., Contact) isn't found in the database, return a 404 Not Found.
            if (
                $e instanceof NotFoundHttpException &&
                $e->getPrevious() instanceof ModelNotFoundException
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Model not found',
                ], 404);
            }

            // Martin's custom exception handling for specific cases:
            // adding more details File and line number
            if (app()->environment(['local', 'staging'])) {
                dd($e->getMessage() . " \nFile: " . $e->getFile() . " \nLine: " . $e->getLine());
            }

            // For any other unhandled exceptions, return a 500 Internal Server Error.
            return response()->json([
                'success' => false,
                'message' => 'An error occurred. ' . $e->getMessage(),
            ], 500);
        });
    })
    ->withSchedule(function (Schedule $schedule) {
        // Laravel built-in cron for clearing resets
        $schedule->command('auth:clear-resets')->monthly();

        // Custom command to send applications to HubSpot
        //this hubspot integration mimic the legacy hubspot integration it was tested succesfully on staging
        //this hubspot integration could start working after shut down the legacy hubspot integration or disable the legacy server cronjob integration
        //$schedule->command('send:applications')->everyFiveMinutes();
    })
    ->create();
