<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    private const AGED_BRIE = 'Aged Brie';
    private const BACKSTAGE_PASS = 'Backstage passes to a TAFKAL80ETC concert';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    private const CONJURED = 'Conjured Mana Cake';

    /**
     * @dataProvider normalItemProvider
     */
    public function testANormalItemLosesQuality(int $sellIn, int $quality, int $expectedSellIn, int $expectedQuality): void
    {
        $item = $this->update(new Item('+5 Dexterity Vest', $sellIn, $quality));

        $this->assertItem($expectedSellIn, $expectedQuality, $item);
    }

    public static function normalItemProvider(): array
    {
        return [
            'loses one point per day' => [10, 20, 9, 19],
            'quality never goes below zero' => [5, 0, 4, 0],
            'expired loses two points per day' => [0, 20, -1, 18],
            'expired stops at zero' => [0, 1, -1, 0],
        ];
    }

    /**
     * @dataProvider agedBrieProvider
     */
    public function testAgedBrieIncreasesQuality(int $sellIn, int $quality, int $expectedSellIn, int $expectedQuality): void
    {
        $item = $this->update(new Item(self::AGED_BRIE, $sellIn, $quality));

        $this->assertItem($expectedSellIn, $expectedQuality, $item);
    }

    public static function agedBrieProvider(): array
    {
        return [
            'increases one point per day' => [2, 0, 1, 1],
            'expired increases two points per day' => [0, 0, -1, 2],
            'capped at fifty' => [2, 50, 1, 50],
            'expired capped at fifty' => [0, 49, -1, 50],
        ];
    }

    /**
     * @dataProvider sulfurasProvider
     */
    public function testSulfurasNeverChanges(int $sellIn, int $quality, int $expectedSellIn, int $expectedQuality): void
    {
        $item = $this->update(new Item(self::SULFURAS, $sellIn, $quality));

        $this->assertItem($expectedSellIn, $expectedQuality, $item);
    }

    public static function sulfurasProvider(): array
    {
        return [
            'never changes' => [10, 80, 10, 80],
            'never changes even with negative sellIn' => [-1, 80, -1, 80],
        ];
    }

    /**
     * @dataProvider backstagePassProvider
     */
    public function testBackstagePassQualityFollowsSellIn(int $sellIn, int $quality, int $expectedSellIn, int $expectedQuality): void
    {
        $item = $this->update(new Item(self::BACKSTAGE_PASS, $sellIn, $quality));

        $this->assertItem($expectedSellIn, $expectedQuality, $item);
    }

    public static function backstagePassProvider(): array
    {
        return [
            'more than ten days: plus one' => [15, 20, 14, 21],
            'boundary at eleven days: plus one' => [11, 20, 10, 21],
            'ten days or less: plus two' => [10, 20, 9, 22],
            'boundary at six days: plus two' => [6, 20, 5, 22],
            'five days or less: plus three' => [5, 20, 4, 23],
            'concert night: quality drops to zero' => [0, 20, -1, 0],
            'after the concert: stays at zero' => [-1, 0, -2, 0],
            'capped at fifty' => [5, 49, 4, 50],
        ];
    }

    /**
     * @dataProvider conjuredProvider
     */
    public function testConjuredItemsDegradeTwiceAsFast(int $sellIn, int $quality, int $expectedSellIn, int $expectedQuality): void
    {
        $item = $this->update(new Item(self::CONJURED, $sellIn, $quality));

        $this->assertItem($expectedSellIn, $expectedQuality, $item);
    }

    public static function conjuredProvider(): array
    {
        return [
            'degrades twice as fast' => [10, 20, 9, 18],
            'degrades twice as fast when expired' => [0, 20, -1, 16],
            'quality never goes below zero' => [10, 1, 9, 0],
            'expired stops at zero' => [0, 3, -1, 0],
        ];
    }

    /**
     * @dataProvider unknownItemProvider
     */
    public function testAnUnknownItemBehavesLikeANormalItem(int $sellIn, int $quality, int $expectedSellIn, int $expectedQuality): void
    {
        $item = $this->update(new Item('foo', $sellIn, $quality));

        $this->assertItem($expectedSellIn, $expectedQuality, $item);
    }

    public static function unknownItemProvider(): array
    {
        return [
            'not expired' => [10, 20, 9, 19],
            'expired' => [0, 20, -1, 18],
        ];
    }

    public function testEveryItemInTheInventoryIsUpdated(): void
    {
        $normal = new Item('+5 Dexterity Vest', 10, 20);
        $brie = new Item(self::AGED_BRIE, 2, 0);
        $sulfuras = new Item(self::SULFURAS, 10, 80);
        $backstage = new Item(self::BACKSTAGE_PASS, 5, 20);

        (new GildedRose([$normal, $brie, $sulfuras, $backstage]))->updateQuality();

        $this->assertItem(9, 19, $normal);
        $this->assertItem(1, 1, $brie);
        $this->assertItem(10, 80, $sulfuras);
        $this->assertItem(4, 23, $backstage);
    }

    public function testItemsAreUpdatedAcrossSeveralDays(): void
    {
        $normal = new Item('+5 Dexterity Vest', 2, 10);
        $brie = new Item(self::AGED_BRIE, 1, 0);
        $sulfuras = new Item(self::SULFURAS, 5, 80);
        $backstage = new Item(self::BACKSTAGE_PASS, 5, 20);

        $gildedRose = new GildedRose([$normal, $brie, $sulfuras, $backstage]);
        $gildedRose->updateQuality();
        $gildedRose->updateQuality();
        $gildedRose->updateQuality();

        $this->assertItem(-1, 6, $normal);
        $this->assertItem(-2, 5, $brie);
        $this->assertItem(5, 80, $sulfuras);
        $this->assertItem(2, 29, $backstage);
    }

    private function update(Item $item): Item
    {
        $items = [$item];
        (new GildedRose($items))->updateQuality();

        return $items[0];
    }

    private function assertItem(int $expectedSellIn, int $expectedQuality, Item $item): void
    {
        $this->assertSame($expectedSellIn, $item->sellIn, 'sellIn');
        $this->assertSame($expectedQuality, $item->quality, 'quality');
    }
}
