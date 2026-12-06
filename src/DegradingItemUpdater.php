<?php

declare(strict_types=1);

namespace GildedRose;

final class DegradingItemUpdater extends BaseItemUpdater
{
    protected function updateQuality(Item $item): void
    {
        $degradation = $item->sellIn <= 0 ? 2 : 1;
        $this->adjustQuality($item, -$degradation);
    }
}
