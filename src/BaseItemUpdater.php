<?php

declare(strict_types=1);

namespace GildedRose;

abstract class BaseItemUpdater implements ItemUpdater
{
    private const MAX_QUALITY = 50;

    public function update(Item $item): void
    {
        $this->updateQuality($item);
        $this->ageOneDay($item);
        if ($item->sellIn < 0) {
            $this->updateExpired($item);
        }
    }

    protected function ageOneDay(Item $item): void
    {
        $item->sellIn--;
    }

    abstract protected function updateQuality(Item $item): void;

    abstract protected function updateExpired(Item $item): void;

    protected function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality++;
        }
    }

    protected function decreaseQuality(Item $item): void
    {
        if ($item->quality > 0) {
            $item->quality--;
        }
    }
}
