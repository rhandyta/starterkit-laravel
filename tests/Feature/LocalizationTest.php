<?php

namespace Tests\Feature;

use Illuminate\Support\Arr;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    public function test_default_locale_is_indonesian(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('<html lang="id">', false);
        $response->assertSee('Beranda');
        $response->assertSee('Klik Saya');
        $this->assertSame('id', app()->getLocale());
    }

    public function test_user_can_switch_locale_to_english_and_back_to_indonesian(): void
    {
        $switchToEnglish = $this->from(route('home'))
            ->get(route('locale.switch', 'en'));

        $switchToEnglish->assertRedirect(route('home'));
        $switchToEnglish->assertSessionHas('locale', 'en');

        $englishHome = $this->get(route('home'));

        $englishHome->assertOk();
        $englishHome->assertSee('<html lang="en">', false);
        $englishHome->assertSee('Home');
        $englishHome->assertSee('Click Me');
        $this->assertSame('en', app()->getLocale());

        $switchToIndonesian = $this->from(route('home'))
            ->get(route('locale.switch', 'id'));

        $switchToIndonesian->assertRedirect(route('home'));
        $switchToIndonesian->assertSessionHas('locale', 'id');

        $indonesianHome = $this->get(route('home'));

        $indonesianHome->assertOk();
        $indonesianHome->assertSee('<html lang="id">', false);
        $indonesianHome->assertSee('Beranda');
        $indonesianHome->assertSee('Klik Saya');
        $this->assertSame('id', app()->getLocale());
    }

    public function test_switching_to_unsupported_locale_returns_not_found(): void
    {
        $response = $this->withSession(['locale' => 'id'])
            ->get(route('locale.switch', 'fr'));

        $response->assertNotFound();
        $response->assertSessionHas('locale', 'id');
    }

    public function test_invalid_session_locale_falls_back_to_default_indonesian(): void
    {
        $response = $this->withSession(['locale' => 'fr'])
            ->get(route('home'));

        $response->assertOk();
        $response->assertSee('<html lang="id">', false);
        $response->assertSee('Klik Saya');
        $this->assertSame('id', app()->getLocale());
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
