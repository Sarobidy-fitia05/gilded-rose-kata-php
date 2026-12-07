<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\InvalidInventory;
use GildedRose\Item;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Characterization tests: they freeze the current behavior of GildedRose::updateQuality()
 * so that it can be refactored without regressions.
 */
final class GildedRoseTest extends TestCase
{
    private const AGED_BRIE = 'Aged Brie';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const BACKSTAGE = 'Backstage passes to a TAFKAL80ETC concert';

    private const CONJURED = 'Conjured Mana Cake';

    private const NORMAL = '+5 Dexterity Vest';

    // --- Normal item ---

    #[Test]
    public function a_normal_item_loses_one_quality_point_and_one_day_per_day(): void
    {
        $this->assertState(self::updateOnce(self::NORMAL, 10, 20), 9, 19);
    }

    #[Test]
    public function a_normal_item_loses_two_quality_points_once_past_its_sell_by_date(): void
    {
        $this->assertState(self::updateOnce(self::NORMAL, 0, 20), -1, 18);
    }

    #[Test]
    public function an_already_expired_normal_item_keeps_degrading_twice_as_fast(): void
    {
        $this->assertState(self::updateOnce(self::NORMAL, -5, 20), -6, 18);
    }

    #[Test]
    public function the_quality_of_a_normal_item_is_never_negative(): void
    {
        $this->assertState(self::updateOnce(self::NORMAL, 5, 0), 4, 0);
    }

    #[Test]
    public function the_quality_of_an_expired_normal_item_is_never_negative(): void
    {
        $this->assertState(self::updateOnce(self::NORMAL, 0, 1), -1, 0);
        $this->assertState(self::updateOnce(self::NORMAL, -1, 0), -2, 0);
    }

    // --- Aged Brie ---

    #[Test]
    public function aged_brie_gains_one_quality_point_per_day(): void
    {
        $this->assertState(self::updateOnce(self::AGED_BRIE, 5, 10), 4, 11);
    }

    #[Test]
    public function aged_brie_gains_two_quality_points_once_past_its_sell_by_date(): void
    {
        $this->assertState(self::updateOnce(self::AGED_BRIE, 0, 10), -1, 12);
    }

    #[Test]
    public function the_quality_of_aged_brie_never_exceeds_fifty(): void
    {
        $this->assertState(self::updateOnce(self::AGED_BRIE, 5, 50), 4, 50);
    }

    #[Test]
    public function the_quality_of_expired_aged_brie_never_exceeds_fifty(): void
    {
        $this->assertState(self::updateOnce(self::AGED_BRIE, 0, 49), -1, 50);
        $this->assertState(self::updateOnce(self::AGED_BRIE, -1, 50), -2, 50);
    }

    // --- Sulfuras ---

    #[Test]
    public function sulfuras_never_changes(): void
    {
        $this->assertState(self::updateOnce(self::SULFURAS, 0, 80), 0, 80);
    }

    #[Test]
    public function sulfuras_never_changes_even_with_a_negative_sell_in(): void
    {
        $this->assertState(self::updateOnce(self::SULFURAS, -1, 80), -1, 80);
    }

    // --- Backstage passes ---

    #[Test]
    public function a_backstage_pass_gains_one_point_when_more_than_ten_days_are_left(): void
    {
        $this->assertState(self::updateOnce(self::BACKSTAGE, 15, 20), 14, 21);
        $this->assertState(self::updateOnce(self::BACKSTAGE, 11, 20), 10, 21);
    }

    #[Test]
    public function a_backstage_pass_gains_two_points_when_ten_days_or_less_are_left(): void
    {
        $this->assertState(self::updateOnce(self::BACKSTAGE, 10, 20), 9, 22);
        $this->assertState(self::updateOnce(self::BACKSTAGE, 6, 20), 5, 22);
    }

    #[Test]
    public function a_backstage_pass_gains_three_points_when_five_days_or_less_are_left(): void
    {
        $this->assertState(self::updateOnce(self::BACKSTAGE, 5, 20), 4, 23);
        $this->assertState(self::updateOnce(self::BACKSTAGE, 1, 20), 0, 23);
    }

    #[Test]
    public function a_backstage_pass_drops_to_zero_after_the_concert(): void
    {
        $this->assertState(self::updateOnce(self::BACKSTAGE, 0, 20), -1, 0);
        $this->assertState(self::updateOnce(self::BACKSTAGE, -1, 20), -2, 0);
    }

    #[Test]
    public function the_quality_of_a_backstage_pass_never_exceeds_fifty(): void
    {
        $this->assertState(self::updateOnce(self::BACKSTAGE, 15, 50), 14, 50);
        $this->assertState(self::updateOnce(self::BACKSTAGE, 10, 49), 9, 50);
        $this->assertState(self::updateOnce(self::BACKSTAGE, 5, 48), 4, 50);
    }

    // --- Conjured items ---

    #[Test]
    public function a_conjured_item_loses_two_quality_points_per_day(): void
    {
        $this->assertState(self::updateOnce(self::CONJURED, 10, 20), 9, 18);
    }

    #[Test]
    public function a_conjured_item_loses_four_quality_points_once_past_its_sell_by_date(): void
    {
        $this->assertState(self::updateOnce(self::CONJURED, 0, 20), -1, 16);
        $this->assertState(self::updateOnce(self::CONJURED, -3, 20), -4, 16);
    }

    #[Test]
    public function the_quality_of_a_conjured_item_is_never_negative(): void
    {
        $this->assertState(self::updateOnce(self::CONJURED, 5, 1), 4, 0);
        $this->assertState(self::updateOnce(self::CONJURED, 5, 0), 4, 0);
        $this->assertState(self::updateOnce(self::CONJURED, 0, 3), -1, 0);
    }

    #[Test]
    public function any_item_whose_name_starts_with_conjured_is_conjured(): void
    {
        $this->assertState(self::updateOnce('Conjured Elixir of the Mongoose', 5, 10), 4, 8);
    }

    // --- Several items / several days ---

    #[Test]
    public function each_item_of_the_inventory_is_updated_independently(): void
    {
        $items = [
            new Item(self::NORMAL, 10, 20),
            new Item(self::AGED_BRIE, 2, 0),
            new Item(self::SULFURAS, 0, 80),
        ];

        (new GildedRose($items))->updateQuality();

        $this->assertState($items[0], 9, 19);
        $this->assertState($items[1], 1, 1);
        $this->assertState($items[2], 0, 80);
    }

    #[Test]
    public function a_normal_item_degrades_over_several_days_across_its_sell_by_date(): void
    {
        $item = new Item(self::NORMAL, 2, 10);
        $app = new GildedRose([$item]);

        $app->updateQuality(); // 1, 9
        $app->updateQuality(); // 0, 8
        $this->assertState($item, 0, 8);

        $app->updateQuality(); // -1, 6
        $this->assertState($item, -1, 6);
    }

    #[Test]
    public function an_empty_inventory_is_supported(): void
    {
        $this->expectNotToPerformAssertions();

        (new GildedRose([]))->updateQuality();
    }

    // --- Invalid input is reported, not hidden ---

    #[Test]
    public function an_inventory_containing_something_else_than_an_item_is_rejected(): void
    {
        $this->expectException(InvalidInventory::class);
        $this->expectExceptionMessage('got null at position 1');

        new GildedRose([new Item(self::NORMAL, 5, 10), null]);
    }

    // --- Helpers ---

    private static function updateOnce(string $name, int $sellIn, int $quality): Item
    {
        $item = new Item($name, $sellIn, $quality);
        (new GildedRose([$item]))->updateQuality();

        return $item;
    }

    private function assertState(Item $item, int $expectedSellIn, int $expectedQuality): void
    {
        $this->assertSame($expectedSellIn, $item->sellIn, 'sellIn');
        $this->assertSame($expectedQuality, $item->quality, 'quality');
    }
}
