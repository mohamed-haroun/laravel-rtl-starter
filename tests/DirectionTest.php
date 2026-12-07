<?php

declare(strict_types=1);

namespace MohamedHaroun\RtlStarter\Tests;

use MohamedHaroun\RtlStarter\Direction;
use PHPUnit\Framework\TestCase;

final class DirectionTest extends TestCase
{
    public function test_rtl_locales(): void
    {
        foreach (['ar', 'ar_EG', 'he', 'fa', 'ur', 'ckb', 'ps', 'sd', 'ug', 'yi', 'dv'] as $locale) {
            $this->assertSame('rtl', Direction::dir($locale), $locale);
        }
    }

    public function test_ltr_locales(): void
    {
        foreach (['en', 'en_US', 'fr', 'de', 'tr', 'id', ''] as $locale) {
            $this->assertSame('ltr', Direction::dir($locale), $locale);
        }
    }

    public function test_case_does_not_matter(): void
    {
        $this->assertTrue(Direction::isRtl('AR'));
        $this->assertSame('rtl', Direction::dir('AR_eg'));
    }

    public function test_opposite(): void
    {
        $this->assertSame('ltr', Direction::opposite('ar'));
        $this->assertSame('rtl', Direction::opposite('en'));
    }
}
