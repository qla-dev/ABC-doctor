<?php

namespace App\Http\Middleware;

use Closure;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Filament\Http\Middleware\Authenticate;

class AuthenticateAdmin extends Authenticate
{
    public function handle($request, Closure $next, ...$guards)
    {
        if ($request->routeIs('filament.admin.pages.dashboard') && ! Filament::auth()->check()) {
            return app(Login::class)();
        }

        return parent::handle($request, $next, ...$guards);
    }
}
