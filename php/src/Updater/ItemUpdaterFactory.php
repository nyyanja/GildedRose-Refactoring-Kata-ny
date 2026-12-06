<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;
use GildedRose\ItemName;

final class ItemUpdaterFactory
{
    public function create(Item $item): ItemUpdater
    {
        return match ($item->name) {
            ItemName::AGED_BRIE => new AgedBrieUpdater(),
            ItemName::BACKSTAGE_PASS => new BackstagePassUpdater(),
            ItemName::SULFURAS => new SulfurasUpdater(),
            ItemName::CONJURED => new ConjuredItemUpdater(),
            default => new NormalItemUpdater(),
        };
    }
}
