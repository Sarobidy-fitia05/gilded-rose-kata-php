<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const AGED_BRIE = 'Aged Brie';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    private const MIN_QUALITY = 0;

    private const MAX_QUALITY = 50;

    private const DOUBLE_GAIN_BELOW_DAYS = 11;

    private const TRIPLE_GAIN_BELOW_DAYS = 6;

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->updateItem($item);
        }
    }

    private function updateItem(Item $item): void
    {
        if ($item->name === self::SULFURAS) {
            return;
        }

        $this->updateQualityForTheDay($item);
        $item->sellIn = $item->sellIn - 1;

        if ($item->sellIn < 0) {
            $this->updateQualityOnceExpired($item);
        }
    }

    private function updateQualityForTheDay(Item $item): void
    {
        switch ($item->name) {
            case self::AGED_BRIE:
                self::increaseQuality($item);
                break;
            case self::BACKSTAGE_PASSES:
                self::increaseQuality($item);
                if ($item->sellIn < self::DOUBLE_GAIN_BELOW_DAYS) {
                    self::increaseQuality($item);
                }
                if ($item->sellIn < self::TRIPLE_GAIN_BELOW_DAYS) {
                    self::increaseQuality($item);
                }
                break;
            default:
                self::decreaseQuality($item);
        }
    }

    private function updateQualityOnceExpired(Item $item): void
    {
        switch ($item->name) {
            case self::AGED_BRIE:
                self::increaseQuality($item);
                break;
            case self::BACKSTAGE_PASSES:
                $item->quality = self::MIN_QUALITY;
                break;
            default:
                self::decreaseQuality($item);
        }
    }

    private static function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality = $item->quality + 1;
        }
    }

    private static function decreaseQuality(Item $item): void
    {
        if ($item->quality > self::MIN_QUALITY) {
            $item->quality = $item->quality - 1;
        }
    }
}
