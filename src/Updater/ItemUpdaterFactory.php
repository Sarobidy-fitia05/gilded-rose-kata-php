<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

/**
 * Chooses the rules that apply to an item, from its name.
 *
 * To support a new kind of item: write its updater, then add one line here.
 */
final readonly class ItemUpdaterFactory
{
    private const AGED_BRIE = 'Aged Brie';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    private const CONJURED_PREFIX = 'Conjured';

    private const NORMAL_DAILY_LOSS = 1;

    private const CONJURED_DAILY_LOSS = 2;

    private ItemUpdater $agedBrie;

    private ItemUpdater $sulfuras;

    private ItemUpdater $backstagePasses;

    private ItemUpdater $conjured;

    private ItemUpdater $normal;

    public function __construct()
    {
        $this->agedBrie = new AgedBrieUpdater();
        $this->sulfuras = new SulfurasUpdater();
        $this->backstagePasses = new BackstagePassUpdater();
        $this->conjured = new DegradingItemUpdater(self::CONJURED_DAILY_LOSS);
        $this->normal = new DegradingItemUpdater(self::NORMAL_DAILY_LOSS);
    }

    public function updaterFor(Item $item): ItemUpdater
    {
        return match (true) {
            $item->name === self::AGED_BRIE => $this->agedBrie,
            $item->name === self::SULFURAS => $this->sulfuras,
            $item->name === self::BACKSTAGE_PASSES => $this->backstagePasses,
            str_starts_with($item->name, self::CONJURED_PREFIX) => $this->conjured,
            default => $this->normal,
        };
    }
}
