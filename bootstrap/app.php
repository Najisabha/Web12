<?php

use App\Http\Middleware\RequireRole;
use App\Http\Middleware\VerifyStudentSession;
use Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['role' => RequireRole::class]);
        $middleware->web(append: [VerifyStudentSession::class]);
        $middleware->prependToPriorityList(AuthenticatesRequests::class, VerifyStudentSession::class);
        $middleware->prependToPriorityList(SubstituteBindings::class, RequireRole::class);
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn (Request $request) => route($request->user()->dashboardRoute()));
    })->withExceptions()->create();
