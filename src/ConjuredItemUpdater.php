<?php

declare(strict_types=1);

namespace GildedRose;

final class ConjuredItemUpdater extends BaseItemUpdater
{
    protected function updateQuality(Item $item): void
    {
        $this->decreaseQuality($item);
        $this->decreaseQuality($item);
    }

    protected function updateExpired(Item $item): void
    {
        $this->decreaseQuality($item);
        $this->decreaseQuality($item);
    }
}
