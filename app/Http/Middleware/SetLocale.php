<?php

namespace App\Http\Middleware;

use App\Support\Localization;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Set the application locale and URL defaults from the route prefix.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $route = $request->route();
        $routeLocale = $route?->parameter('locale');

        $locale = Localization::isSupported($routeLocale)
            ? (string) $routeLocale
            : Localization::defaultLocale();

        app()->setLocale($locale);
        URL::defaults(['locale' => $locale]);

        if ($route !== null) {
            $route->forgetParameter('locale');
        }

        return $next($request);
    }
}
