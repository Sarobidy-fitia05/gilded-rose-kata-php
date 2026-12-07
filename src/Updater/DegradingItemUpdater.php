<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\ItemState;

/**
 * An item that loses quality every day, twice as fast once expired.
 * The daily loss is 1 for a normal item and 2 for a conjured one.
 */
final readonly class DegradingItemUpdater extends AgingItemUpdater
{
    public function __construct(
        private int $dailyLoss,
    ) {
        if ($dailyLoss < 1) {
            throw new \InvalidArgumentException(
                sprintf('The daily quality loss must be at least 1, got %d.', $dailyLoss)
            );
        }
    }

    protected function changeQualityForTheDay(ItemState $state): ItemState
    {
        return $state->withQualityDecreasedBy($this->dailyLoss);
    }

    protected function changeQualityOnceExpired(ItemState $state): ItemState
    {
        return $state->withQualityDecreasedBy($this->dailyLoss);
    }
}
