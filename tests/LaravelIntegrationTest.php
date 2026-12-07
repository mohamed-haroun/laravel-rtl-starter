<?php

declare(strict_types=1);

namespace MohamedHaroun\RtlStarter\Tests;

use MohamedHaroun\RtlStarter\Http\Middleware\SetLocale;
use MohamedHaroun\RtlStarter\RtlStarterServiceProvider;
use Orchestra\Testbench\TestCase;

final class LaravelIntegrationTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [RtlStarterServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        // The web group needs a key to encrypt its session cookie.
        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
    }

    protected function defineRoutes($router): void
    {
        // Registered first, so the {locale} catch-all below does not swallow it.
        $router->middleware(['web', SetLocale::class])->get('/unprefixed', fn () => 'locale='.app()->getLocale());

        $router->middleware(SetLocale::class)->prefix('{locale}')->group(function () use ($router) {
            $router->get('/', fn () => 'locale='.app()->getLocale().' dir='.\MohamedHaroun\RtlStarter\Direction::dir(app()->getLocale()));
            $router->get('/products', fn () => 'locale='.app()->getLocale());
        });
    }

    public function test_the_prefix_sets_the_locale_and_the_direction(): void
    {
        $this->get('/ar')->assertOk()->assertSee('locale=ar dir=rtl', false);
        $this->get('/en')->assertOk()->assertSee('locale=en dir=ltr', false);
    }

    public function test_deeper_pages_get_the_locale_too(): void
    {
        $this->get('/ar/products')->assertOk()->assertSee('locale=ar', false);
    }

    public function test_a_locale_outside_the_allow_list_is_a_404(): void
    {
        $this->get('/fr')->assertNotFound();
        $this->get('/fr/products')->assertNotFound();
    }

    public function test_an_unprefixed_page_keeps_the_app_default(): void
    {
        $this->get('/unprefixed')->assertOk()->assertSee('locale=en', false);
    }

    public function test_the_session_fallback_is_off_by_default(): void
    {
        $this->withSession(['locale' => 'ar'])->get('/unprefixed')->assertSee('locale=en', false);
    }

    public function test_the_session_fallback_works_when_switched_on(): void
    {
        config(['rtl-starter.session_fallback' => true]);

        $this->withSession(['locale' => 'ar'])->get('/unprefixed')->assertSee('locale=ar', false);
    }

    public function test_the_session_fallback_ignores_a_locale_outside_the_allow_list(): void
    {
        config(['rtl-starter.session_fallback' => true]);

        $this->withSession(['locale' => 'fr'])->get('/unprefixed')->assertSee('locale=en', false);
    }

    public function test_the_allow_list_comes_from_the_config(): void
    {
        config(['rtl-starter.locales' => ['ar', 'en', 'fr']]);

        $this->get('/fr')->assertOk()->assertSee('locale=fr dir=ltr', false);
    }

    public function test_the_dir_directive(): void
    {
        app()->setLocale('ar');
        $this->assertSame('rtl', trim($this->blade('@dir')->__toString()));

        app()->setLocale('en');
        $this->assertSame('ltr', trim($this->blade('@dir')->__toString()));
    }

    public function test_the_layout_renders_rtl_with_no_font_by_default(): void
    {
        app()->setLocale('ar');

        $html = $this->blade('<x-rtl::layout title="متجري">مرحبا</x-rtl::layout>')->__toString();

        $this->assertStringContainsString('dir="rtl"', $html);
        $this->assertStringContainsString('lang="ar"', $html);
        $this->assertStringContainsString('<title>متجري</title>', $html);
        $this->assertStringContainsString('مرحبا', $html);
        $this->assertStringNotContainsString('fonts.googleapis.com', $html);
        $this->assertStringContainsString('system-ui', $html);
    }

    public function test_the_layout_renders_ltr_for_english(): void
    {
        app()->setLocale('en');

        $html = $this->blade('<x-rtl::layout>hi</x-rtl::layout>')->__toString();

        $this->assertStringContainsString('dir="ltr"', $html);
        $this->assertStringContainsString('lang="en"', $html);
    }

    public function test_the_layout_loads_a_configured_google_font(): void
    {
        app()->setLocale('ar');
        config(['rtl-starter.font.key' => 'ibm-plex-sans-arabic']);

        $html = $this->blade('<x-rtl::layout>x</x-rtl::layout>')->__toString();

        $this->assertStringContainsString('family=IBM+Plex+Sans+Arabic:wght@400;600', $html);
        $this->assertStringContainsString('--app-font: "IBM Plex Sans Arabic", ', $html);
        $this->assertStringNotContainsString('Cairo', $html);
    }

    public function test_the_layout_takes_a_font_from_the_component_attribute(): void
    {
        app()->setLocale('ar');

        $html = $this->blade('<x-rtl::layout font="noto-naskh-arabic" :weights="[400]">x</x-rtl::layout>')->__toString();

        $this->assertStringContainsString('family=Noto+Naskh+Arabic:wght@400&', $html);
    }

    public function test_the_layout_uses_a_self_hosted_font_without_google(): void
    {
        app()->setLocale('ar');
        config([
            'rtl-starter.font.family' => 'My Arabic',
            'rtl-starter.font.css_url' => 'https://cdn.shop.test/fonts/arabic.css',
        ]);

        $html = $this->blade('<x-rtl::layout>x</x-rtl::layout>')->__toString();

        $this->assertStringContainsString('https://cdn.shop.test/fonts/arabic.css', $html);
        $this->assertStringContainsString('--app-font: "My Arabic", ', $html);
        $this->assertStringNotContainsString('fonts.googleapis.com', $html);
    }

    public function test_the_layout_accepts_a_custom_stack(): void
    {
        app()->setLocale('ar');
        config(['rtl-starter.font.stack' => '"Custom", sans-serif']);

        $html = $this->blade('<x-rtl::layout>x</x-rtl::layout>')->__toString();

        $this->assertStringContainsString('--app-font: "Custom", sans-serif', $html);
    }

    public function test_the_config_can_be_published(): void
    {
        $this->artisan('vendor:publish', ['--tag' => 'rtl-starter-config'])->assertSuccessful();

        $this->assertFileExists(config_path('rtl-starter.php'));
    }
}
