<?php

declare(strict_types=1);

namespace Kaveraa\KeycloakSanctum\Http\Controllers;

use Illuminate\Http\Request;
use Kaveraa\KeycloakSanctum\SocialiteDriver;
use Symfony\Component\HttpFoundation\RedirectResponse;

/**
 * GET /sso/login: redirects to the Keycloak login page.
 *
 * The frontend may pass ?state=...: it is sent back with the code, so the frontend can check
 * that the code comes from a login it started (login CSRF).
 */
class LoginController
{
    public function __invoke(Request $request, SocialiteDriver $driver): RedirectResponse
    {
        $state = $request->query('state');

        if (is_string($state) && preg_match('/^[A-Za-z0-9_-]{16,128}$/', $state) === 1) {
            $request->session()->put('keycloak-sanctum.state', $state);
        } else {
            $request->session()->forget('keycloak-sanctum.state');
        }

        return $driver->make()->redirect();
    }
}
