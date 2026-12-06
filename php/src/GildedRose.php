<?php

declare(strict_types=1);

namespace GildedRose;

use GildedRose\Updater\ItemUpdaterFactory;

final class GildedRose
{
    /** @var Item[] */
    private array $items;

    private ItemUpdaterFactory $updaterFactory;

    /**
     * @param Item[] $items
     */
    public function __construct(array $items)
    {
        $this->items = $items;
        $this->updaterFactory = new ItemUpdaterFactory();
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->updaterFactory->create($item)->update($item);
        }
    }
}
