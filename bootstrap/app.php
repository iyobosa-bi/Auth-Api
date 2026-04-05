<?php

use App\Exceptions\Handler;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException as ExceptionMethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Exception\RouteNotFoundException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        // web: __DIR__.'/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        $middleware->validateCsrfTokens(except: [
            'api/*',
        ]);
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        $handler =  new Handler();

        //register the exceptions in the handeler
        $exceptions->render(function (ModelNotFoundException $e, $request) use ($handler) {
            dd($request);
            if ($request->expectsJson() || $request->is('api/*')) return $handler->modelNotFound($e);
        });

        $exceptions->render(function (NotFoundHttpException $e, $request) use ($handler) {

            if ($request->expectsJson() || $request->is('api/*')) return $handler->routeNotFound($e);
        });

        $exceptions->render(function (ExceptionMethodNotAllowedHttpException $e, $request) use ($handler) {

            if ($request->expectsJson() || $request->is('api/*')) return $handler->methodNotAllowed($e);
        });



        //
    })->create();
