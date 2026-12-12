<?php

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectUsersTo('/panel');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // La restricción de la base también protege dos altas simultáneas del mismo documento.
        $exceptions->render(function (UniqueConstraintViolationException $error, Request $request) {
            if (!$request->isMethod('get') && !$request->expectsJson()) {
                return back()->withInput($request->except(['password','password_confirmation']))
                    ->withErrors(['duplicado'=>'Ya existe un registro con esos datos. Revise el documento, código o correo.']);
            }
            return null;
        });
    })->create();
