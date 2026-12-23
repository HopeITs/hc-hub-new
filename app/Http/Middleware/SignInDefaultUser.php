<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Build phase only: every visitor works as the one default user, so no page
 * asks for a login. Does nothing outside the local and testing environments.
 */
class SignInDefaultUser
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->environment('local', 'testing') && Auth::guest()) {
            $defaultUser = User::query()->where('email', User::DEFAULT_EMAIL)->first();

            if ($defaultUser !== null) {
                Auth::login($defaultUser);
            }
        }

        return $next($request);
    }
}
