<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\ItemState;

/**
 * The daily rules of one kind of item.
 *
 * Pure function: it receives today's state and returns tomorrow's, without modifying anything.
 */
interface ItemUpdater
{
    public function nextState(ItemState $today): ItemState;
}
