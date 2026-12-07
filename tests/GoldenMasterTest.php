<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Golden master: compares the evolution of a very large number of items over several days
 * with a reference output generated from the original code.
 *
 * The reference file is the same one as in the Java version: both original implementations
 * produce exactly the same output, so this test also proves that the PHP port behaves like the Java one.
 *
 * To regenerate the reference (only when a behavior change is intended):
 * GOLDEN_UPDATE=1 vendor/bin/phpunit --filter GoldenMasterTest
 */
final class GoldenMasterTest extends TestCase
{
    private const NAMES = [
        '+5 Dexterity Vest',
        'Aged Brie',
        'Sulfuras, Hand of Ragnaros',
        'Backstage passes to a TAFKAL80ETC concert',
    ];

    private const DAYS = 3;

    private const REFERENCE = __DIR__ . '/fixtures/golden-master.txt';

    #[Test]
    public function the_behavior_matches_the_golden_master(): void
    {
        $actual = self::simulate();

        if (getenv('GOLDEN_UPDATE') === '1') {
            file_put_contents(self::REFERENCE, $actual);
        }

        $this->assertSame(file_get_contents(self::REFERENCE), $actual);
    }

    private static function simulate(): string
    {
        $output = '';
        foreach (self::NAMES as $name) {
            for ($sellIn = -2; $sellIn <= 15; $sellIn++) {
                for ($quality = 0; $quality <= 50; $quality++) {
                    $output .= self::simulateOne($name, $sellIn, $quality);
                }
            }
        }

        // Sulfuras is legendary: its quality is 80.
        for ($sellIn = -2; $sellIn <= 15; $sellIn++) {
            $output .= self::simulateOne('Sulfuras, Hand of Ragnaros', $sellIn, 80);
        }

        return $output;
    }

    private static function simulateOne(string $name, int $sellIn, int $quality): string
    {
        $item = new Item($name, $sellIn, $quality);
        $app = new GildedRose([$item]);

        $line = (string) $item;
        for ($day = 1; $day <= self::DAYS; $day++) {
            $app->updateQuality();
            $line .= " -> {$item->sellIn},{$item->quality}";
        }

        return $line . "\n";
    }
}
