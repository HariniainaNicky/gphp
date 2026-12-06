<?php

declare(strict_types=1);

namespace GildedRose;

final class AgedBrieUpdater extends BaseItemUpdater
{
    protected function updateQuality(Item $item): void
    {
        $increase = $item->sellIn <= 0 ? 2 : 1;
        $this->adjustQuality($item, $increase);
    }
}
