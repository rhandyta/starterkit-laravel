<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $supportedLocales = array_keys(config('app.supported_locales', ['id' => 'Indonesia', 'en' => 'English']));
        $defaultLocale = config('app.locale', 'id');
        $sessionLocale = $request->session()->get('locale');

        $locale = is_string($sessionLocale) && in_array($sessionLocale, $supportedLocales, true)
            ? $sessionLocale
            : $defaultLocale;

        app()->setLocale($locale);

        return $next($request);
    }
}
