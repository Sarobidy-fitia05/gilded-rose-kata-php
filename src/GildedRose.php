<?php

declare(strict_types=1);

namespace GildedRose;

use GildedRose\Updater\ItemUpdaterFactory;

/**
 * The inn: once a day, every item of the inventory is updated according to its kind.
 *
 * This is the only place where items are modified: the rules compute a new state,
 * and the result is written back here.
 */
final class GildedRose
{
    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items,
        private readonly ItemUpdaterFactory $updaters = new ItemUpdaterFactory(),
    ) {
        self::assertOnlyItems($items);
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->updateItem($item);
        }
    }

    private function updateItem(Item $item): void
    {
        $tomorrow = $this->updaters
            ->updaterFor($item)
            ->nextState(ItemState::of($item));

        $item->sellIn = $tomorrow->sellIn;
        $item->quality = $tomorrow->quality;
    }

    /**
     * @param array<mixed> $items
     */
    private static function assertOnlyItems(array $items): void
    {
        foreach ($items as $position => $item) {
            if (! $item instanceof Item) {
                throw InvalidInventory::notAnItem($position, $item);
            }
        }
    }
}
