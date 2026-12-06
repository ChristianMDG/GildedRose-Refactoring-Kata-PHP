<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const AGED_BRIE = 'Aged Brie';
    private const BACKSTAGE = 'Backstage passes to a TAFKAL80ETC concert';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    private const MAX_QUALITY = 50;

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {}

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->updateItem($item);
        }
    }

    private function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality++;
        }
    }

    private function decreaseQuality(Item $item): void
    {
        if ($item->quality > 0) {
            $item->quality--;
        }
    }

    private function updateAgedBrie(Item $item): void
    {
        $item->sellIn--;
        $this->increaseQuality($item);
        if ($item->sellIn < 0) {
            $this->increaseQuality($item);
        }
    }

    private function updateBackstage(Item $item): void
    {
        $this->increaseQuality($item);
        if ($item->sellIn < 11) {
            $this->increaseQuality($item);
        }
        if ($item->sellIn < 6) {
            $this->increaseQuality($item);
        }
        $item->sellIn--;
        if ($item->sellIn < 0) {
            $item->quality = 0;
        }
    }

    private function updateItem(Item $item): void
    {
        if ($item->name === self::SULFURAS) {
            return;
        }
        if ($item->name === self::AGED_BRIE) {
            $this->updateAgedBrie($item);
            return;
        }
        if ($item->name === self::BACKSTAGE) {
            $this->updateBackstage($item);
            return;
        }
        if ($item->name != self::AGED_BRIE and $item->name != self::BACKSTAGE) {
            if ($item->quality > 0) {
                if ($item->name != self::SULFURAS) {
                    $item->quality = $item->quality - 1;
                }
            }
        } else {
            if ($item->quality < 50) {
                $item->quality = $item->quality + 1;
                if ($item->name == self::BACKSTAGE) {
                    if ($item->sellIn < 11) {
                        if ($item->quality < 50) {
                            $item->quality = $item->quality + 1;
                        }
                    }
                    if ($item->sellIn < 6) {
                        if ($item->quality < 50) {
                            $item->quality = $item->quality + 1;
                        }
                    }
                }
            }
        }

        if ($item->name != self::SULFURAS) {
            $item->sellIn = $item->sellIn - 1;
        }

        if ($item->sellIn < 0) {
            if ($item->name != self::AGED_BRIE) {
                if ($item->name != self::BACKSTAGE) {
                    if ($item->quality > 0) {
                        if ($item->name != self::SULFURAS) {
                            $item->quality = $item->quality - 1;
                        }
                    }
                } else {
                    $item->quality = $item->quality - $item->quality;
                }
            } else {
                if ($item->quality < 50) {
                    $item->quality = $item->quality + 1;
                }
            }
        }
    }
}
