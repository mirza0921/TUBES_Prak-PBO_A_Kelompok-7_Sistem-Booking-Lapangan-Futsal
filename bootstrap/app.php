<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\EnsureUserHasRole;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(api: __DIR__.'/../routes/api.php', commands: __DIR__.'/../routes/console.php', health: '/up')
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['role' => EnsureUserHasRole::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (Throwable $e, $request) {
            if (!$request->is('api/*')) return null;
            $status = method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500;
            $status = $status >= 400 && $status < 600 ? $status : 500;
            return response()->json([
                'success' => false,
                'message' => $status === 500 ? 'Terjadi kesalahan pada server.' : $e->getMessage(),
                'error' => ['code' => class_basename($e), 'details' => config('app.debug') ? ['exception' => class_basename($e)] : null]
            ], $status);
        });
    })->create();
