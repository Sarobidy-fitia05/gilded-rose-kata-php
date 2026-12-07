<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\ItemState;

/**
 * Sulfuras is legendary: it is never sold and never loses quality.
 */
final readonly class SulfurasUpdater implements ItemUpdater
{
    public function nextState(ItemState $today): ItemState
    {
        return $today;
    }
}
