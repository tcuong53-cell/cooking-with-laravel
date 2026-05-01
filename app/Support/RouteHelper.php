<?php

if (! function_exists('route_recipe_show')) {
    function route_recipe_show(string $publicId, ?string $slug, string $locale): string
    {
        $routeName = $locale === 'nl' ? 'recipes.show.nl' : 'recipes.show.en';

        return $slug
            ? route($routeName, ['public_id' => $publicId, 'slug' => $slug, 'locale' => $locale])
            : route($routeName, ['public_id' => $publicId, 'locale' => $locale]);
    }
}

if (! function_exists('switch_locale_route')) {
    function switch_locale_route(string $newLocale): string
    {
        $route = request()->route();
        if (!$route) {
            return url('/' . $newLocale);
        }

        $currentRouteName = $route->getName();
        $currentParams = $route->parameters();

        $currentParams['locale'] = $newLocale;

        if ($currentRouteName && (str_ends_with($currentRouteName, '.nl') || str_ends_with($currentRouteName, '.en'))) {
            $newRouteName = substr($currentRouteName, 0, -3) . '.' . $newLocale;
            return route($newRouteName, $currentParams);
        }

        if ($currentRouteName) {
            return route($currentRouteName, $currentParams);
        }

        return url('/' . $newLocale);
    }
}

if (! function_exists('localized_canonical_url')) {
    function localized_canonical_url(string $url, string $locale): string
    {
        $domainLocales = config('app.locale_domains', []);
        // Find the FIRST domain matching the locale to use as canonical (e.g. savedflavors.nl for nl)
        // Note: Production domains are usually preferred, but we just use the mapped domains.
        // It's safer to just let the user specify primary domains for canonicals if needed,
        // but here we just reverse the mapping if possible.
        // If we are on .local, we want .local.nl. If on production, we want .nl.
        $host = request()->getHost();
        $isLocal = str_contains($host, '.local.');

        $targetHost = null;
        foreach ($domainLocales as $domain => $domainLocale) {
            if ($domainLocale === $locale) {
                // If we're on local, pick the local domain. Otherwise pick the non-local domain.
                if ($isLocal && str_contains($domain, '.local.')) {
                    $targetHost = $domain;
                    break;
                }
                if (!$isLocal && !str_contains($domain, '.local.')) {
                    $targetHost = $domain;
                    break;
                }
            }
        }

        if ($targetHost) {
            $parsedUrl = parse_url($url);
            $scheme = $parsedUrl['scheme'] ?? (request()->isSecure() ? 'https' : 'http');
            $path = $parsedUrl['path'] ?? '';
            $query = isset($parsedUrl['query']) ? '?' . $parsedUrl['query'] : '';
            return $scheme . '://' . $targetHost . $path . $query;
        }

        return $url;
    }
}
