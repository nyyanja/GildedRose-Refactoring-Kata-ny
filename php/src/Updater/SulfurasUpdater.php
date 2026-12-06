<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class SulfurasUpdater extends AbstractItemUpdater
{
    public function update(Item $item): void
    {
        // Sulfuras is legendary: neither sellIn nor quality ever changes.
    }
}
