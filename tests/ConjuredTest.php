<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;

class ConjuredTest extends TestCase
{
    use UpdatesItems;

    public static function cases(): array
    {
        return [
            'perd 2 de qualité par jour' => [10, 20, 9, 18],
            'perd 4 de qualité une fois la date passée' => [0, 10, -1, 6],
            'ne descend jamais sous 0' => [5, 1, 4, 0],
        ];
    }

    /** @dataProvider cases */
    public function testConjuredDegradesTwiceAsFast(int $sellIn, int $quality, int $expSellIn, int $expQuality): void
    {
        $item = $this->updateOnce(self::CONJURED, $sellIn, $quality);

        $this->assertSame($expSellIn, $item->sellIn);
        $this->assertSame($expQuality, $item->quality);
    }
}
