<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class AgedBrieUpdater extends AbstractItemUpdater
{
    public function update(Item $item): void
    {
        $this->increaseQuality($item, 1);

        $this->age($item);

        if ($this->isExpired($item)) {
            $this->increaseQuality($item, 1);
        }
    }
}
