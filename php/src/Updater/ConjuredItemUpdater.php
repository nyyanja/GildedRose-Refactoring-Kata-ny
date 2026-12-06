<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class ConjuredItemUpdater extends AbstractItemUpdater
{
    private const DEGRADATION = 2;

    public function update(Item $item): void
    {
        $this->degrade($item, self::DEGRADATION);
    }
}
