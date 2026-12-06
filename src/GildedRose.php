<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private ItemUpdaterFactory $factory;

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
        $this->factory = new ItemUpdaterFactory();
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->factory->create($item)->update($item);
        }
    }
}
