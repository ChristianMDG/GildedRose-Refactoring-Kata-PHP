<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;

trait UpdatesItems
{
    private const BRIE = 'Aged Brie';
    private const BACKSTAGE = 'Backstage passes to a TAFKAL80ETC concert';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    private const NORMAL = '+5 Dexterity Vest';
    private const CONJURED = 'Conjured Mana Cake';

    private function updateOnce(string $name, int $sellIn, int $quality): Item
    {
        $items = [new Item($name, $sellIn, $quality)];
        (new GildedRose($items))->updateQuality();

        return $items[0];
    }
}
