<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * Immutable snapshot of what changes every day on an item: its sell-in date and its quality.
 *
 * Every method returns a new state, so the update rules can be written as pure functions.
 * The quality bounds (0 to 50) live here and nowhere else.
 */
final readonly class ItemState
{
    public const MIN_QUALITY = 0;

    public const MAX_QUALITY = 50;

    public function __construct(
        public int $sellIn,
        public int $quality,
    ) {
    }

    public static function of(Item $item): self
    {
        return new self($item->sellIn, $item->quality);
    }

    public function isExpired(): bool
    {
        return $this->sellIn < 0;
    }

    public function oneDayLater(): self
    {
        return new self($this->sellIn - 1, $this->quality);
    }

    /**
     * Never goes above the maximum; a quality already above it (legacy data) is left as is.
     */
    public function withQualityIncreasedBy(int $points): self
    {
        if ($this->quality >= self::MAX_QUALITY) {
            return $this;
        }

        return $this->withQuality(min(self::MAX_QUALITY, $this->quality + $points));
    }

    /**
     * Never goes below the minimum; a quality already below it (legacy data) is left as is.
     */
    public function withQualityDecreasedBy(int $points): self
    {
        if ($this->quality <= self::MIN_QUALITY) {
            return $this;
        }

        return $this->withQuality(max(self::MIN_QUALITY, $this->quality - $points));
    }

    public function withQualityReset(): self
    {
        return $this->withQuality(self::MIN_QUALITY);
    }

    private function withQuality(int $quality): self
    {
        return new self($this->sellIn, $quality);
    }
}
