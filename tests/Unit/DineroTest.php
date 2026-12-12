<?php

namespace Tests\Unit;

use App\Services\Dinero;
use PHPUnit\Framework\TestCase;

class DineroTest extends TestCase
{
    public function test_los_importes_se_suman_en_centimos(): void
    {
        self::assertSame(16000, 2 * Dinero::centimos('80.00'));
        self::assertSame(4010, Dinero::centimos('40.1'));
        self::assertSame('120.00', Dinero::decimal(16000 - 4000));
    }
}
