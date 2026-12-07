<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * Raised when the inventory given to the inn cannot be updated.
 */
final class InvalidInventory extends \InvalidArgumentException
{
    public static function notAnItem(int|string $position, mixed $value): self
    {
        return new self(sprintf(
            'The inventory must only contain %s objects, got %s at position %s.',
            Item::class,
            get_debug_type($value),
            $position,
        ));
    }
}
