<header class="border-b border-gray-200 bg-white">
    <nav class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3" aria-label="{{ __('app.nav.home') }}">
        <div class="flex items-center gap-6">
            <a href="{{ route('home') }}" class="text-base font-semibold text-gray-900">
                {{ config('app.name', 'Laravel') }}
            </a>
            <a href="{{ route('home') }}" class="text-sm text-gray-600 hover:text-gray-900">
                {{ __('app.nav.home') }}
            </a>
        </div>

        <div class="flex items-center gap-2" role="group" aria-label="{{ __('app.nav.language') }}">
            @foreach (config('app.supported_locales', []) as $localeCode => $localeLabel)
                <a
                    href="{{ $alternateUrls[$localeCode] ?? route('home', ['locale' => $localeCode]) }}"
                    hreflang="{{ $localeCode }}"
                    lang="{{ $localeCode }}"
                    title="{{ $localeLabel }}"
                    @if (app()->getLocale() === $localeCode) aria-current="page" @endif
                    @class([
                        'rounded px-2.5 py-1 text-xs font-medium uppercase transition-colors',
                        'bg-gray-900 text-white' => app()->getLocale() === $localeCode,
                        'bg-gray-100 text-gray-700 hover:bg-gray-200' => app()->getLocale() !== $localeCode,
                    ])
                >
                    {{ $localeCode }}
                </a>
            @endforeach
        </div>
    </nav>
</header>
