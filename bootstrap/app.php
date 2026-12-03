<?php

use App\Http\Middleware\EnsureStudentAuthenticated;
use App\Http\Middleware\NoCacheHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->redirectGuestsTo('/login');
        $middleware->redirectUsersTo('/dashboard');
        $middleware->appendToGroup('web', NoCacheHeaders::class);
        $middleware->alias([
            'student.auth' => EnsureStudentAuthenticated::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (TokenMismatchException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Sesi halaman diperbarui, silakan coba lagi.'], 419);
            }

            if ($request->is('siswa/logout')) {
                return redirect()->route('student.login')
                    ->with('success', 'Anda telah keluar dari Portal Siswa.');
            }

            if ($request->is('logout')) {
                return redirect()->route('login')
                    ->with('success', 'Anda telah keluar dari sistem UKS.');
            }

            return redirect()->back()
                ->withInput($request->except(['password', '_token']))
                ->with('warning', 'Sesi formulir diperbarui otomatis. Silakan kirim ulang.');
        });

        $exceptions->render(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() === 419) {
                if ($request->is('siswa/logout')) {
                return redirect()->route('student.login')
                    ->with('success', 'Anda telah keluar dari Portal Siswa.');
            }

            if ($request->is('logout')) {
                    return redirect()->route('login')
                        ->with('success', 'Anda telah keluar dari sistem UKS.');
                }

                return redirect()->back()
                    ->withInput($request->except(['password', '_token']))
                    ->with('warning', 'Sesi formulir diperbarui otomatis. Silakan kirim ulang.');
            }
        });
    })->create();
