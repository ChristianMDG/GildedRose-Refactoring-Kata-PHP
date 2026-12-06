<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;

class BackstageThresholdsTest extends TestCase
{
    use UpdatesItems;

    public static function cases(): array
    {
        return [
            '+1 quand il reste plus de 10 jours' => [15, 20, 14, 21],
            '+1 quand il reste exactement 11 jours' => [11, 20, 10, 21],
            '+2 quand il reste 10 jours' => [10, 20, 9, 22],
            '+2 quand il reste 6 jours' => [6, 20, 5, 22],
            '+3 quand il reste 5 jours' => [5, 20, 4, 23],
            '+3 quand il reste 1 jour' => [1, 20, 0, 23],
            'tombe à 0 une fois le concert passé' => [0, 20, -1, 0],
        ];
    }

    /** @dataProvider cases */
    public function testBackstageThresholds(int $sellIn, int $quality, int $expSellIn, int $expQuality): void
    {
        $item = $this->updateOnce(self::BACKSTAGE, $sellIn, $quality);

        $this->assertSame($expSellIn, $item->sellIn);
        $this->assertSame($expQuality, $item->quality);
    }
}
