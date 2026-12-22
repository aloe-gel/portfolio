<?php

use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [HandleInertiaRequests::class]);
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->respond(function (Response $response) {
            $request = request();
            $status = $response->getStatusCode();
            if (! $request->expectsJson() && ! app()->environment('testing') &&
                in_array($status, [403, 404, 419, 429, 500, 503], true) &&
                (! config('app.debug') || $status < 500)) {
                $page = Inertia::render('Error', ['status' => $status])->toResponse($request);
                foreach (['Retry-After', 'X-RateLimit-Limit', 'X-RateLimit-Remaining'] as $header) {
                    if ($response->headers->has($header)) {
                        $page->headers->set($header, $response->headers->get($header));
                    }
                }

                return $page->setStatusCode($status);
            }

            return $response;
        });
    })->create();
