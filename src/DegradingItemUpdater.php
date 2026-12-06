<?php

declare(strict_types=1);

namespace GildedRose;

final class DegradingItemUpdater extends BaseItemUpdater
{
    public function __construct(
        private int $degradationRate = 1
    ) {
    }

    protected function updateQuality(Item $item): void
    {
        $daysRate = $item->sellIn <= 0 ? 2 : 1;
        $this->adjustQuality($item, -$this->degradationRate * $daysRate);
    }
}
