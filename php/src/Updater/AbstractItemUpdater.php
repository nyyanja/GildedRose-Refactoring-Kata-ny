<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

abstract class AbstractItemUpdater implements ItemUpdater
{
    protected const MIN_QUALITY = 0;
    protected const MAX_QUALITY = 50;

    protected function increaseQuality(Item $item, int $amount): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality = min(self::MAX_QUALITY, $item->quality + $amount);
        }
    }

    protected function decreaseQuality(Item $item, int $amount): void
    {
        if ($item->quality > self::MIN_QUALITY) {
            $item->quality = max(self::MIN_QUALITY, $item->quality - $amount);
        }
    }

    protected function degrade(Item $item, int $amount): void
    {
        $this->decreaseQuality($item, $amount);

        $this->age($item);

        if ($this->isExpired($item)) {
            $this->decreaseQuality($item, $amount);
        }
    }

    protected function age(Item $item): void
    {
        $item->sellIn = $item->sellIn - 1;
    }

    protected function isExpired(Item $item): bool
    {
        return $item->sellIn < 0;
    }
}
