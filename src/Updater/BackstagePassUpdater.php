<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\ItemState;

/**
 * Backstage passes gain value as the concert gets closer, and are worthless once it is over.
 */
final readonly class BackstagePassUpdater extends AgingItemUpdater
{
    private const DOUBLE_GAIN_BELOW_DAYS = 11;

    private const TRIPLE_GAIN_BELOW_DAYS = 6;

    protected function changeQualityForTheDay(ItemState $state): ItemState
    {
        return $state->withQualityIncreasedBy(self::pointsGainedWith($state->sellIn));
    }

    protected function changeQualityOnceExpired(ItemState $state): ItemState
    {
        return $state->withQualityReset();
    }

    private static function pointsGainedWith(int $daysBeforeConcert): int
    {
        return match (true) {
            $daysBeforeConcert < self::TRIPLE_GAIN_BELOW_DAYS => 3,
            $daysBeforeConcert < self::DOUBLE_GAIN_BELOW_DAYS => 2,
            default => 1,
        };
    }
}
