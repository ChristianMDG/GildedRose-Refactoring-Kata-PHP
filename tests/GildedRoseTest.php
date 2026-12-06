<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    use UpdatesItems;

    public function testNormalItemLosesOneQualityPointPerDay(): void
    {
        $item = $this->updateOnce(self::NORMAL, 10, 20);

        $this->assertSame(9, $item->sellIn);
        $this->assertSame(19, $item->quality);
    }
}
