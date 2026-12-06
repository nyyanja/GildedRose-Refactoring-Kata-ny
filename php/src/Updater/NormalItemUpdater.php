<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class NormalItemUpdater extends AbstractItemUpdater
{
    public function update(Item $item): void
    {
        $this->degrade($item, 1);
    }
}
