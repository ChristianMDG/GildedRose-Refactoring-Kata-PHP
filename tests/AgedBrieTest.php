<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;

class AgedBrieTest extends TestCase
{
    use UpdatesItems;

    public static function cases(): array
    {
        return [
            'gagne 1 de qualité par jour' => [10, 20, 9, 21],
            'ne dépasse jamais 50' => [10, 50, 9, 50],
            'gagne 2 de qualité une fois la date passée' => [0, 20, -1, 22],
            'plafonne à 50 le jour de péremption' => [0, 49, -1, 50],
            'reste à 50 une fois la date passée' => [0, 50, -1, 50],
        ];
    }

    /** @dataProvider cases */
    public function testAgedBrie(int $sellIn, int $quality, int $expSellIn, int $expQuality): void
    {
        $item = $this->updateOnce(self::BRIE, $sellIn, $quality);

        $this->assertSame($expSellIn, $item->sellIn);
        $this->assertSame($expQuality, $item->quality);
    }
}
