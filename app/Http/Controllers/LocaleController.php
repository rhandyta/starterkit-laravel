<?php

namespace App\Http\Controllers;

use App\Support\Localization;
use Illuminate\Http\RedirectResponse;

class LocaleController extends Controller
{
    /**
     * Permanently redirect the unprefixed root URL to the default locale home page.
     */
    public function __invoke(): RedirectResponse
    {
        return redirect()->route('home', [
            'locale' => Localization::defaultLocale(),
        ], 301);
    }
}
