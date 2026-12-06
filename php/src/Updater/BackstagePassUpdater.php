<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class BackstagePassUpdater extends AbstractItemUpdater
{
    public function update(Item $item): void
    {
        $this->increaseQuality($item, 1);

        if ($item->sellIn < 11) {
            $this->increaseQuality($item, 1);
        }

        if ($item->sellIn < 6) {
            $this->increaseQuality($item, 1);
        }

        $this->age($item);

        if ($this->isExpired($item)) {
            $item->quality = self::MIN_QUALITY;
        }
    }
}
