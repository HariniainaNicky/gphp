<?php

declare(strict_types=1);

namespace GildedRose;

final class BackstagePassUpdater extends BaseItemUpdater
{
    protected function updateQuality(Item $item): void
    {
        if ($item->sellIn <= 0) {
            $item->quality = 0;

            return;
        }

        $increase = match (true) {
            $item->sellIn <= 5 => 3,
            $item->sellIn <= 10 => 2,
            default => 1,
        };

        $this->adjustQuality($item, $increase);
    }
}
