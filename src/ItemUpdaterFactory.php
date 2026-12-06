<?php

declare(strict_types=1);

namespace GildedRose;

final class ItemUpdaterFactory
{
    private const AGED_BRIE = 'Aged Brie';
    private const BACKSTAGE = 'Backstage passes to a TAFKAL80ETC concert';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    private const CONJURED_PREFIX = 'Conjured';

    public function create(Item $item): ItemUpdater
    {
        return match (true) {
            $item->name === self::SULFURAS => new SulfurasUpdater(),
            $item->name === self::AGED_BRIE => new AgedBrieUpdater(),
            $item->name === self::BACKSTAGE => new BackstagePassUpdater(),
            str_starts_with($item->name, self::CONJURED_PREFIX) => new ConjuredItemUpdater(),
            default => new DegradingItemUpdater(),
        };
    }
}
