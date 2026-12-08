<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class Localization
{
    /**
     * Get the list of supported locale codes.
     *
     * @return list<string>
     */
    public static function supportedLocales(): array
    {
        /** @var array<string, string> $locales */
        $locales = config('app.supported_locales', ['id' => 'Indonesia', 'en' => 'English']);

        return array_keys($locales);
    }

    /**
     * Get the configured default locale code.
     */
    public static function defaultLocale(): string
    {
        $configured = config('app.default_locale', 'id');

        if (is_string($configured) && self::isSupported($configured)) {
            return $configured;
        }

        return self::supportedLocales()[0] ?? 'id';
    }

    /**
     * Determine whether the given locale code is supported.
     */
    public static function isSupported(mixed $locale): bool
    {
        return is_string($locale) && in_array($locale, self::supportedLocales(), true);
    }

    /**
     * Get the Open Graph locale string for the given locale code.
     */
    public static function ogLocale(string $locale): string
    {
        /** @var array<string, string> $ogLocales */
        $ogLocales = config('app.og_locales', ['id' => 'id_ID', 'en' => 'en_US']);

        return $ogLocales[$locale] ?? $locale;
    }

    /**
     * Build localized URLs for every supported locale for the current request.
     *
     * @return array<string, string>
     */
    public static function alternateUrls(?Request $request = null, bool $absolute = true): array
    {
        $request ??= request();
        $route = $request->route();
        $isLocalizedRoute = self::isLocalizedRoute($request);
        $urls = [];

        foreach (self::supportedLocales() as $locale) {
            if ($isLocalizedRoute && $route !== null) {
                $routeName = $route->getName();

                if (is_string($routeName)) {
                    $routeParameters = Arr::only(
                        $route->parametersWithoutNulls(),
                        $route->parameterNames()
                    );

                    $urls[$locale] = route(
                        $routeName,
                        array_merge($routeParameters, ['locale' => $locale]),
                        $absolute
                    );

                    continue;
                }
            }

            $urls[$locale] = route('home', ['locale' => $locale], $absolute);
        }

        return $urls;
    }

    /**
     * Build the self-referencing canonical URL for the current localized route.
     */
    public static function canonicalUrl(?Request $request = null): ?string
    {
        $request ??= request();

        if (! self::isLocalizedRoute($request)) {
            return null;
        }

        $alternateUrls = self::alternateUrls($request, true);
        $activeLocale = app()->getLocale();

        return $alternateUrls[$activeLocale] ?? $alternateUrls[self::defaultLocale()] ?? null;
    }

    /**
     * Determine whether the current request matched a named localized route.
     */
    public static function isLocalizedRoute(?Request $request = null): bool
    {
        $request ??= request();
        $route = $request->route();

        if ($route === null || ! is_string($route->getName())) {
            return false;
        }

        return in_array('locale', $route->parameterNames(), true);
    }
}
