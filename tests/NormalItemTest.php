<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;

class NormalItemTest extends TestCase
{
    use UpdatesItems;

    public static function cases(): array
    {
        return [
            'perd 1 de qualité par jour' => [10, 20, 9, 19],
            'perd 2 de qualité une fois la date passée' => [0, 10, -1, 8],
            'ne descend jamais sous 0' => [5, 0, 4, 0],
            'ne descend pas sous 0 le jour de péremption' => [0, 1, -1, 0],
        ];
    }

    /** @dataProvider cases */
    public function testNormalItem(int $sellIn, int $quality, int $expSellIn, int $expQuality): void
    {
        $item = $this->updateOnce(self::NORMAL, $sellIn, $quality);

        $this->assertSame($expSellIn, $item->sellIn);
        $this->assertSame($expQuality, $item->quality);
    }
}
