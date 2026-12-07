<?php

declare(strict_types=1);

namespace MohamedHaroun\RtlStarter\Tests;

use Illuminate\Http\Request;
use MohamedHaroun\RtlStarter\Locale;
use Orchestra\Testbench\TestCase;

final class LocaleTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['rtl-starter.locales' => ['ar', 'en']]);
    }

    private function request(string $url): Request
    {
        return Request::create($url);
    }

    public function test_switches_the_locale_segment(): void
    {
        $url = Locale::switchUrl('en', $this->request('https://shop.test/ar/products'));

        $this->assertSame('https://shop.test/en/products', $url);
    }

    public function test_keeps_the_query_string(): void
    {
        $url = Locale::switchUrl('en', $this->request('https://shop.test/ar/products?page=2&sort=new'));

        $this->assertSame('https://shop.test/en/products?page=2&sort=new', $url);
    }

    public function test_keeps_deeper_segments(): void
    {
        $url = Locale::switchUrl('ar', $this->request('https://shop.test/en/products/12/edit'));

        $this->assertSame('https://shop.test/ar/products/12/edit', $url);
    }

    public function test_prepends_when_the_path_has_no_locale(): void
    {
        $url = Locale::switchUrl('ar', $this->request('https://shop.test/products'));

        $this->assertSame('https://shop.test/ar/products', $url);
    }

    public function test_prepends_on_the_root_url(): void
    {
        $url = Locale::switchUrl('ar', $this->request('https://shop.test/'));

        $this->assertSame('https://shop.test/ar', $url);
    }

    public function test_a_path_that_looks_like_a_locale_but_is_not_allowed_is_kept(): void
    {
        // "products" is not an allowed locale, so it is not treated as one.
        $url = Locale::switchUrl('ar', $this->request('https://shop.test/products'));

        $this->assertSame('https://shop.test/ar/products', $url);
    }
}
