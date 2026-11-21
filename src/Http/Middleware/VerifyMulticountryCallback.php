<?php

declare(strict_types=1);

namespace Emanate\BeemSms\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Authenticates Multicountry Messaging Platform callbacks.
 *
 * The platform sends no credentials of its own, so a shared secret is carried in the
 * callback URL you register with Beem, as a `token` query parameter. An Authorization
 * header carrying the same token is accepted too.
 */
class VerifyMulticountryCallback
{
    public function handle(Request $request, Closure $next): Response
    {
        if ( ! config('beem.multicountry.callback.verify_token', true)) {
            return $next($request);
        }

        $expected = config('beem.multicountry.callback.token');

        if ( ! is_string($expected) || $expected === '') {
            return response('Callback token is not configured', 401);
        }

        $provided = (string) $request->query('token', '');

        if ($provided === '') {
            $provided = (string) preg_replace('/^(Bearer|Token)\s+/i', '', (string) $request->header('Authorization', ''));
        }

        if ($provided !== '' && hash_equals($expected, $provided)) {
            return $next($request);
        }

        return response('Unauthorized', 401);
    }
}
