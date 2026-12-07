<?php

declare(strict_types=1);

namespace MohamedHaroun\RtlStarter\Tests;

use MohamedHaroun\RtlStarter\Direction;
use PHPUnit\Framework\TestCase;

final class DirectionTest extends TestCase
{
    public function test_rtl_locales(): void
    {
        $this->assertSame('rtl', Direction::dir('ar'));
        $this->assertSame('rtl', Direction::dir('ar_EG'));
        $this->assertSame('rtl', Direction::dir('he'));
    }

    public function test_ltr_locales(): void
    {
        $this->assertSame('ltr', Direction::dir('en'));
        $this->assertSame('ltr', Direction::dir('fr'));
    }
}
