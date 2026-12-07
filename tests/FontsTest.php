<?php

declare(strict_types=1);

namespace MohamedHaroun\RtlStarter\Tests;

use InvalidArgumentException;
use MohamedHaroun\RtlStarter\Fonts;
use PHPUnit\Framework\TestCase;

final class FontsTest extends TestCase
{
    public function test_the_list_covers_the_fonts_the_readme_recommends(): void
    {
        foreach (['cairo', 'ibm-plex-sans-arabic', 'tajawal', 'almarai', 'noto-naskh-arabic', 'noto-kufi-arabic', 'readex-pro'] as $key) {
            $this->assertTrue(Fonts::has($key), $key);
        }
    }

    public function test_every_font_has_a_family_a_category_and_a_reason(): void
    {
        foreach (Fonts::keys() as $key) {
            $entry = Fonts::entry($key);

            $this->assertNotSame('', $entry['family'], $key);
            $this->assertContains($entry['category'], ['sans', 'serif', 'display'], $key);
            $this->assertNotSame('', $entry['use'], $key);
        }
    }

    public function test_css_url_encodes_the_family_and_sorts_the_weights(): void
    {
        $url = Fonts::cssUrl('ibm-plex-sans-arabic', [600, 400, 400]);

        $this->assertSame('https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;600&display=swap', $url);
    }

    public function test_css_url_without_weights_asks_for_no_axis(): void
    {
        $this->assertSame(
            'https://fonts.googleapis.com/css2?family=Cairo&display=swap',
            Fonts::cssUrl('cairo', [])
        );
    }

    public function test_unknown_font_is_refused_and_the_message_lists_the_options(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageMatches('/Cairo|ibm-plex-sans-arabic/');

        Fonts::family('comic-sans');
    }

    public function test_stack_puts_the_chosen_family_first(): void
    {
        $stack = Fonts::stack('cairo');

        $this->assertStringStartsWith('"Cairo", ', $stack);
        $this->assertStringContainsString('system-ui', $stack);
        $this->assertStringContainsString('sans-serif', $stack);
    }

    public function test_stack_without_a_font_is_only_the_fallback(): void
    {
        $this->assertStringNotContainsString('Cairo', Fonts::stack(null));
        $this->assertStringContainsString('system-ui', Fonts::stack(null));
    }

    public function test_stack_for_a_custom_family(): void
    {
        $this->assertStringStartsWith('"Noto Sans Arabic", ', Fonts::stackFor('Noto Sans Arabic'));
    }

    public function test_link_contains_preconnect_and_the_stylesheet(): void
    {
        $link = Fonts::link('cairo', [400, 700]);

        $this->assertStringContainsString('fonts.googleapis.com', $link);
        $this->assertStringContainsString('fonts.gstatic.com', $link);
        $this->assertStringContainsString('family=Cairo:wght@400;700', $link);
    }
}
