<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;

class BackstageCapTest extends TestCase
{
    use UpdatesItems;

    public static function cases(): array
    {
        return [
            'palier 10 jours, départ 49' => [10, 49, 9, 50],
            'palier 5 jours, départ 49' => [5, 49, 4, 50],
            'palier 5 jours, départ 48' => [5, 48, 4, 50],
            'loin du concert, départ 50' => [15, 50, 14, 50],
        ];
    }

    /** @dataProvider cases */
    public function testBackstageQualityCap(int $sellIn, int $quality, int $expSellIn, int $expQuality): void
    {
        $item = $this->updateOnce(self::BACKSTAGE, $sellIn, $quality);

        $this->assertSame($expSellIn, $item->sellIn);
        $this->assertSame($expQuality, $item->quality);
    }
}
