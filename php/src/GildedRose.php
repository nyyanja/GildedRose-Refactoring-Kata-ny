<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const AGED_BRIE = 'Aged Brie';
    private const BACKSTAGE_PASS = 'Backstage passes to a TAFKAL80ETC concert';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const MIN_QUALITY = 0;
    private const MAX_QUALITY = 50;

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->updateItem($item);
        }
    }

    private function updateItem(Item $item): void
    {
        if ($this->isSulfuras($item)) {
            return;
        }

        if ($this->isAgedBrie($item)) {
            $this->updateAgedBrie($item);
        } elseif ($this->isBackstagePass($item)) {
            $this->updateBackstagePass($item);
        } else {
            $this->updateNormalItem($item);
        }
    }

    private function updateNormalItem(Item $item): void
    {
        $this->decreaseQuality($item, 1);

        $item->sellIn = $item->sellIn - 1;

        if ($this->isExpired($item)) {
            $this->decreaseQuality($item, 1);
        }
    }

    private function updateAgedBrie(Item $item): void
    {
        $this->increaseQuality($item, 1);

        $item->sellIn = $item->sellIn - 1;

        if ($this->isExpired($item)) {
            $this->increaseQuality($item, 1);
        }
    }

    private function updateBackstagePass(Item $item): void
    {
        $this->increaseQuality($item, 1);

        if ($item->sellIn < 11) {
            $this->increaseQuality($item, 1);
        }

        if ($item->sellIn < 6) {
            $this->increaseQuality($item, 1);
        }

        $item->sellIn = $item->sellIn - 1;

        if ($this->isExpired($item)) {
            $item->quality = 0;
        }
    }

    private function increaseQuality(Item $item, int $amount): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality = min(self::MAX_QUALITY, $item->quality + $amount);
        }
    }

    private function decreaseQuality(Item $item, int $amount): void
    {
        if ($item->quality > self::MIN_QUALITY) {
            $item->quality = max(self::MIN_QUALITY, $item->quality - $amount);
        }
    }

    private function isExpired(Item $item): bool
    {
        return $item->sellIn < 0;
    }

    private function isAgedBrie(Item $item): bool
    {
        return $item->name === self::AGED_BRIE;
    }

    private function isBackstagePass(Item $item): bool
    {
        return $item->name === self::BACKSTAGE_PASS;
    }

    private function isSulfuras(Item $item): bool
    {
        return $item->name === self::SULFURAS;
    }
}
