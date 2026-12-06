<?php

declare(strict_types=1);

namespace GildedRose;

final class ItemUpdaterFactory
{
    private const AGED_BRIE_NAME = 'Aged Brie';
    private const BACKSTAGE_PASS_NAME = 'Backstage passes to a TAFKAL80ETC concert';
    private const SULFURAS_NAME = 'Sulfuras, Hand of Ragnaros';

    private AgedBrieUpdater $agedBrieUpdater;
    private BackstagePassUpdater $backstagePassUpdater;
    private DegradingItemUpdater $degradingItemUpdater;
    private SulfurasUpdater $sulfurasUpdater;

    public function __construct()
    {
        $this->agedBrieUpdater = new AgedBrieUpdater();
        $this->backstagePassUpdater = new BackstagePassUpdater();
        $this->degradingItemUpdater = new DegradingItemUpdater();
        $this->sulfurasUpdater = new SulfurasUpdater();
    }

    public function updaterFor(Item $item): ItemUpdater
    {
        if ($item->name === self::AGED_BRIE_NAME) {
            return $this->agedBrieUpdater;
        }

        if ($item->name === self::BACKSTAGE_PASS_NAME) {
            return $this->backstagePassUpdater;
        }

        if ($item->name === self::SULFURAS_NAME) {
            return $this->sulfurasUpdater;
        }

        return $this->degradingItemUpdater;
    }
}
