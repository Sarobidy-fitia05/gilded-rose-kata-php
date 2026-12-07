<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\ItemState;

/**
 * Template of a day for an item that ages:
 * its quality changes, one day passes, then an expired item gets a second adjustment.
 *
 * Subclasses only say how their quality evolves.
 */
abstract readonly class AgingItemUpdater implements ItemUpdater
{
    final public function nextState(ItemState $today): ItemState
    {
        $tomorrow = $this->changeQualityForTheDay($today)->oneDayLater();

        if ($tomorrow->isExpired()) {
            return $this->changeQualityOnceExpired($tomorrow);
        }

        return $tomorrow;
    }

    abstract protected function changeQualityForTheDay(ItemState $state): ItemState;

    abstract protected function changeQualityOnceExpired(ItemState $state): ItemState;
}
