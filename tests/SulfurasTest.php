<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;

class SulfurasTest extends TestCase
{
    use UpdatesItems;

    public static function cases(): array
    {
        return [
            'ne change jamais' => [10, 80],
            'ne change pas à sellIn 0' => [0, 80],
            'ne change pas à sellIn négatif' => [-1, 80],
        ];
    }

    /** @dataProvider cases */
    public function testSulfurasNeverChanges(int $sellIn, int $quality): void
    {
        $item = $this->updateOnce(self::SULFURAS, $sellIn, $quality);

        $this->assertSame($sellIn, $item->sellIn);
        $this->assertSame($quality, $item->quality);
    }
}
