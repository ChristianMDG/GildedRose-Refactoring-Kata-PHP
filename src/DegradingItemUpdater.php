<?php

declare(strict_types=1);

namespace GildedRose;

final class DegradingItemUpdater extends BaseItemUpdater
{
    protected function updateQuality(Item $item): void
    {
        $this->decreaseQuality($item);
    }

    protected function updateExpired(Item $item): void
    {
        $this->decreaseQuality($item);
    }
}
