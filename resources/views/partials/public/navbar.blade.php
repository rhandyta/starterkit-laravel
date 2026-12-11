<header class="absolute inset-x-0 top-0 z-50 w-full bg-transparent">
    <nav class="mx-auto grid max-w-7xl grid-cols-[1fr_auto_1fr] items-center py-2" aria-label="{{ __('app.nav.home') }}">

        <ul class="flex items-center gap-6 justify-self-start">
            <li>
                <a href="{{ route('home') }}" class="text-sm text-gray-600 hover:text-gray-900">
                    {{ __('app.nav.home') }}
                </a>
            </li>
            <li>
                <a href="{{ route('home') }}" class="text-base font-semibold text-gray-900">
                    {{ config('app.name', 'Laravel') }}
                </a>
            </li>
            <li>
                <a href="{{ route('home') }}" class="text-sm text-gray-600 hover:text-gray-900">
                    {{ __('app.nav.home') }}
                </a>
            </li>
        </ul>

        <div class="justify-self-center">
            <a
                href="{{ route('home') }}"
                class="inline-flex items-center justify-center transition-opacity duration-200 hover:opacity-80"
            >
                <img
                    src="{{ asset('assets/images/logo.svg') }}"
                    alt="{{ config('app.name', 'Austindo Geo Energi') }}"
                    class="block h-11 w-auto max-w-[180px] object-contain"
                    loading="eager"
                >
            </a>
        </div>

         <ul
            class="flex items-center gap-4 justify-self-end"
            role="group"
            aria-label="{{ __('app.nav.language') }}"
        >
            @foreach (config('app.supported_locales', []) as $localeCode => $localeLabel)
                @php
                    $isActive = app()->getLocale() === $localeCode;

                    $flagCode = [
                        'id' => 'id',
                        'en' => 'gb',
                    ][$localeCode] ?? $localeCode;
                @endphp

                <li>
                    <a
                        href="{{ $alternateUrls[$localeCode] ?? route('home', ['locale' => $localeCode]) }}"
                        hreflang="{{ $localeCode }}"
                        lang="{{ $localeCode }}"
                        title="{{ $localeLabel }}"
                        aria-label="{{ $localeLabel }}"
                        @if ($isActive) aria-current="page" @endif
                        @class([
                            'inline-flex items-center justify-center rounded-sm p-1 transition-all duration-200',
                            'ring-1 ring-gray-400 ring-offset-1 opacity-100' => $isActive,
                            'opacity-60 hover:opacity-100' => !$isActive,
                        ])
                    >
                        <span
                            class="fi fi-{{ $flagCode }} text-xl"
                            aria-hidden="true"
                        ></span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>
</header>
