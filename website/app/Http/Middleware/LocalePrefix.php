<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

/**
 * Serves every page under an optional language prefix (/ar/components/button)
 * without registering the routes twice, which keeps route:cache working.
 *
 * Runs before routing: it strips a known prefix from the request, sets the app
 * locale, and makes route() and url() add the prefix back, so links stay in the
 * current language. asset() is untouched, so Vite builds load from the root.
 */
final class LocalePrefix
{
    public function handle(Request $request, Closure $next): Response
    {
        $locales = array_keys(config('docs.locales'));
        $default = $locales[0];
        $segment = $request->segment(1);

        if ($segment === null || $segment === $default || !in_array($segment, $locales, true)) {
            app()->setLocale($default);
            // Reset, in case a long-lived worker served a prefixed page before.
            URL::formatPathUsing(fn(string $path) => $path);

            return $next($request);
        }

        app()->setLocale($segment);
        URL::formatPathUsing(fn(string $path) => '/' . $segment . rtrim($path, '/'));

        $stripped = substr($request->getPathInfo(), strlen($segment) + 1) ?: '/';
        $query = $request->getQueryString();

        $request = $request->duplicate(server: array_merge($request->server->all(), [
            'REQUEST_URI' => $stripped . ($query ? '?' . $query : ''),
        ]));
        app()->instance('request', $request);

        return $next($request);
    }
}
