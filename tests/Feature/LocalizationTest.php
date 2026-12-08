<?php

namespace Tests\Feature;

use App\Support\Localization;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    public function test_root_url_permanently_redirects_to_default_indonesian_locale(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('home', ['locale' => 'id']));
        $response->assertStatus(301);
    }

    public function test_indonesian_prefixed_home_renders_indonesian_content_and_seo_tags(): void
    {
        $response = $this->get('/id');

        $response->assertOk();
        $response->assertSee('<html lang="id">', false);
        $response->assertSee('Beranda');
        $response->assertSee('Klik Saya');
        $response->assertSee('<link rel="canonical" href="'.url('/id').'">', false);
        $response->assertSee('<link rel="alternate" hreflang="id" href="'.url('/id').'">', false);
        $response->assertSee('<link rel="alternate" hreflang="en" href="'.url('/en').'">', false);
        $response->assertSee('<link rel="alternate" hreflang="x-default" href="'.url('/id').'">', false);
        $response->assertSee('<meta property="og:url" content="'.url('/id').'">', false);
        $response->assertSee('<meta property="og:locale" content="id_ID">', false);
        $response->assertSee('<meta property="og:locale:alternate" content="en_US">', false);
        $response->assertSee('hreflang="en"', false);
        $response->assertSee('aria-current="page"', false);
        $this->assertSame('id', app()->getLocale());
    }

    public function test_english_prefixed_home_renders_english_content_and_bidirectional_seo_tags(): void
    {
        $response = $this->get('/en');

        $response->assertOk();
        $response->assertSee('<html lang="en">', false);
        $response->assertSee('Home');
        $response->assertSee('Click Me');
        $response->assertSee('<link rel="canonical" href="'.url('/en').'">', false);
        $response->assertSee('<link rel="alternate" hreflang="id" href="'.url('/id').'">', false);
        $response->assertSee('<link rel="alternate" hreflang="en" href="'.url('/en').'">', false);
        $response->assertSee('<link rel="alternate" hreflang="x-default" href="'.url('/id').'">', false);
        $response->assertSee('<meta property="og:url" content="'.url('/en').'">', false);
        $response->assertSee('<meta property="og:locale" content="en_US">', false);
        $response->assertSee('<meta property="og:locale:alternate" content="id_ID">', false);
        $this->assertSame('en', app()->getLocale());
    }

    public function test_canonical_and_hreflang_urls_strip_query_parameters(): void
    {
        $response = $this->get('/id?utm_source=google&fbclid=123');

        $response->assertOk();
        $response->assertSee('<link rel="canonical" href="'.url('/id').'">', false);
        $response->assertSee('<link rel="alternate" hreflang="en" href="'.url('/en').'">', false);
        $response->assertDontSee('utm_source=google', false);
    }

    public function test_unsupported_locale_prefix_returns_not_found(): void
    {
        $response = $this->get('/fr');

        $response->assertNotFound();
    }

    public function test_localized_route_with_parameters_preserves_parameters_and_sets_url_defaults(): void
    {
        Route::middleware('web')
            ->prefix('{locale}')
            ->whereIn('locale', Localization::supportedLocales())
            ->group(function () {
                Route::get('/articles/{slug}', function (string $slug) {
                    return response()->json([
                        'locale' => app()->getLocale(),
                        'slug' => $slug,
                        'self_url' => route('test.articles.show', ['slug' => $slug]),
                        'alternates' => Localization::alternateUrls(),
                    ]);
                })->name('test.articles.show');
            });

        app('router')->getRoutes()->refreshNameLookups();

        $response = $this->get('/en/articles/laravel-seo');

        $response->assertOk();
        $response->assertExactJson([
            'locale' => 'en',
            'slug' => 'laravel-seo',
            'self_url' => url('/en/articles/laravel-seo'),
            'alternates' => [
                'id' => url('/id/articles/laravel-seo'),
                'en' => url('/en/articles/laravel-seo'),
            ],
        ]);
    }

    #[DataProvider('translationFilesProvider')]
    public function test_indonesian_and_english_translation_keys_match(string $file): void
    {
        $indonesianKeys = array_keys(Arr::dot(require lang_path("id/{$file}.php")));
        $englishKeys = array_keys(Arr::dot(require lang_path("en/{$file}.php")));

        sort($indonesianKeys);
        sort($englishKeys);

        $this->assertSame($englishKeys, $indonesianKeys);
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function translationFilesProvider(): array
    {
        return [
            'app' => ['app'],
            'auth' => ['auth'],
            'pagination' => ['pagination'],
            'passwords' => ['passwords'],
            'validation' => ['validation'],
        ];
    }
}
