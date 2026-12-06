<?php

declare(strict_types=1);

namespace GildedRose;

final class ItemUpdaterFactory
{
    private const AGED_BRIE = 'Aged Brie';
    private const BACKSTAGE = 'Backstage passes to a TAFKAL80ETC concert';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    public function create(Item $item): ItemUpdater
    {
        return match ($item->name) {
            self::SULFURAS => new SulfurasUpdater(),
            self::AGED_BRIE => new AgedBrieUpdater(),
            self::BACKSTAGE => new BackstagePassUpdater(),
            default => new DegradingItemUpdater(),
        };
    }
}
