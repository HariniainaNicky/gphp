<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    /**
     * @dataProvider itemRules
     */
    public function testUpdateQualityFollowsItemRules(
        string $name,
        int $sellIn,
        int $quality,
        int $expectedSellIn,
        int $expectedQuality
    ): void {
        $item = new Item($name, $sellIn, $quality);
        $gildedRose = new GildedRose([$item]);

        $gildedRose->updateQuality();

        self::assertSame($expectedSellIn, $item->sellIn);
        self::assertSame($expectedQuality, $item->quality);
    }

    public static function itemRules(): array
    {
        return [
            'ordinary item loses one quality before sell by date' => ['Elixir', 5, 10, 4, 9],
            'ordinary item loses two quality after sell by date' => ['Elixir', 0, 10, -1, 8],
            'ordinary item quality never becomes negative' => ['Elixir', 0, 1, -1, 0],
            'aged brie increases in quality' => ['Aged Brie', 5, 10, 4, 11],
            'aged brie increases twice after sell by date' => ['Aged Brie', 0, 10, -1, 12],
            'quality never exceeds fifty' => ['Aged Brie', 5, 50, 4, 50],
            'sulfuras never changes' => ['Sulfuras, Hand of Ragnaros', 0, 80, 0, 80],
            'backstage pass gains one when more than ten days remain' => ['Backstage passes to a TAFKAL80ETC concert', 11, 10, 10, 11],
            'backstage pass gains two at ten days' => ['Backstage passes to a TAFKAL80ETC concert', 10, 10, 9, 12],
            'backstage pass gains two at six days' => ['Backstage passes to a TAFKAL80ETC concert', 6, 10, 5, 12],
            'backstage pass gains three at five days' => ['Backstage passes to a TAFKAL80ETC concert', 5, 10, 4, 13],
            'backstage pass quality is capped at fifty' => ['Backstage passes to a TAFKAL80ETC concert', 5, 49, 4, 50],
            'backstage pass becomes worthless after concert' => ['Backstage passes to a TAFKAL80ETC concert', 0, 10, -1, 0],
            'conjured item loses two quality before sell by date' => ['Conjured Mana Cake', 5, 10, 4, 8],
            'conjured item loses four quality after sell by date' => ['Conjured Mana Cake', 0, 10, -1, 6],
            'conjured item quality never becomes negative' => ['Conjured Mana Cake', 0, 3, -1, 0],
        ];
    }
}
