<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class ConjuredItemUpdater extends AbstractItemUpdater
{
    private const DEGRADATION = 2;

    public function update(Item $item): void
    {
        $this->decreaseQuality($item, self::DEGRADATION);

        $this->age($item);

        if ($this->isExpired($item)) {
            $this->decreaseQuality($item, self::DEGRADATION);
        }
    }
}
