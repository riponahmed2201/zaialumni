<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Http\Request;

class InstallMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (file_exists(storage_path('installed'))) {
            return $next($request);
        } else {
            Artisan::call('storage:link');
            Artisan::call('view:clear');
            Artisan::call('route:clear');
            Artisan::call('config:clear');
            Artisan::call('cache:clear');
            return redirect()->route('ZaiInstaller::pre-install');
        }
    }

    // public function handle(Request $request, Closure $next)
    // {
    //     // Installer check completely skipped
    //     if (!file_exists(storage_path('installed'))) {
    //         // Optional: create the file manually so future requests bypass installer
    //         file_put_contents(storage_path('installed'), 'installed');
    //     }

    //     return $next($request);
    // }
}
