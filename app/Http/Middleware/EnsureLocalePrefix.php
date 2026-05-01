<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureLocalePrefix
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Do not intercept API or debugbar routes
        if ($request->is('api/*') || $request->is('_debugbar/*')) {
            return $next($request);
        }

        $localeSegment = $request->segment(1);
        $availableLocales = config('app.available_locales', ['en', 'nl']);

        if (!in_array($localeSegment, $availableLocales)) {
            $host = $request->getHost();
            $domainLocales = config('app.locale_domains', []);
            $locale = $domainLocales[$host] ?? config('app.locale', 'nl');

            $path = ltrim($request->getPathInfo(), '/');
            $url = '/' . $locale . ($path ? '/' . $path : '');

            $query = $request->getQueryString();
            if ($query) {
                $url .= '?' . $query;
            }

            return redirect($url, 301);
        }

        app()->setLocale($localeSegment);
        \Illuminate\Support\Facades\URL::defaults(['locale' => $localeSegment]);

        return $next($request);
    }
}
