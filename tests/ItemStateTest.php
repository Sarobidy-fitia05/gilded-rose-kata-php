<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\ItemState;
use GildedRose\Updater\DegradingItemUpdater;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * The rules are pure: computing tomorrow never modifies today.
 */
final class ItemStateTest extends TestCase
{
    #[Test]
    public function changing_a_state_returns_a_new_one_and_leaves_the_original_untouched(): void
    {
        $today = new ItemState(10, 20);

        $tomorrow = $today->oneDayLater()->withQualityDecreasedBy(3);

        $this->assertEquals(new ItemState(10, 20), $today);
        $this->assertEquals(new ItemState(9, 17), $tomorrow);
    }

    #[Test]
    public function an_updater_does_not_modify_the_state_it_receives(): void
    {
        $today = new ItemState(0, 20);

        $tomorrow = (new DegradingItemUpdater(1))->nextState($today);

        $this->assertEquals(new ItemState(0, 20), $today);
        $this->assertEquals(new ItemState(-1, 18), $tomorrow);
    }

    #[Test]
    public function a_quality_already_out_of_bounds_is_left_as_is(): void
    {
        $this->assertSame(80, (new ItemState(5, 80))->withQualityIncreasedBy(1)->quality);
        $this->assertSame(-3, (new ItemState(5, -3))->withQualityDecreasedBy(1)->quality);
    }

    #[Test]
    public function a_degrading_item_must_lose_at_least_one_point_per_day(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new DegradingItemUpdater(0);
    }
}
