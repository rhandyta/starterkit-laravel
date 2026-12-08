<?php

namespace App\Providers;

use App\Support\Localization;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        URL::defaults(['locale' => Localization::defaultLocale()]);

        View::composer(['partials.public.header', 'partials.public.navbar'], function (ViewInstance $view): void {
            $activeLocale = app()->getLocale();
            $alternateUrls = Localization::alternateUrls();
            $ogAlternateLocales = [];

            foreach (Localization::supportedLocales() as $localeCode) {
                if ($localeCode !== $activeLocale) {
                    $ogAlternateLocales[] = Localization::ogLocale($localeCode);
                }
            }

            $view->with([
                'canonicalUrl' => Localization::canonicalUrl(),
                'alternateUrls' => $alternateUrls,
                'defaultLocale' => Localization::defaultLocale(),
                'ogLocale' => Localization::ogLocale($activeLocale),
                'ogAlternateLocales' => $ogAlternateLocales,
            ]);
        });
    }
}
