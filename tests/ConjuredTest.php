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
            'perd 1 de qualité par jour (comme un article normal)' => [10, 20, 9, 19],
            'perd 2 de qualité une fois la date passée' => [0, 10, -1, 8],
        ];
    }

    /** @dataProvider cases */
    public function testConjuredCurrentBehaviour(int $sellIn, int $quality, int $expSellIn, int $expQuality): void
    {
        $item = $this->updateOnce(self::CONJURED, $sellIn, $quality);

        $this->assertSame($expSellIn, $item->sellIn);
        $this->assertSame($expQuality, $item->quality);
    }
}
