<?php

declare(strict_types=1);

namespace GildedRose;

abstract class BaseItemUpdater implements ItemUpdater
{
    public function update(Item $item): void
    {
        $this->updateQuality($item);
        --$item->sellIn;
    }

    abstract protected function updateQuality(Item $item): void;

    protected function adjustQuality(Item $item, int $amount): void
    {
        $item->quality = max(0, min(50, $item->quality + $amount));
    }
}
