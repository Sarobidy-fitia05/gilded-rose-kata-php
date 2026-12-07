<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\ItemState;

/**
 * Aged Brie gets better with age, and twice as fast once expired.
 */
final readonly class AgedBrieUpdater extends AgingItemUpdater
{
    protected function changeQualityForTheDay(ItemState $state): ItemState
    {
        return $state->withQualityIncreasedBy(1);
    }

    protected function changeQualityOnceExpired(ItemState $state): ItemState
    {
        return $state->withQualityIncreasedBy(1);
    }
}
