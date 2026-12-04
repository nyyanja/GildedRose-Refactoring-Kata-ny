package com.gildedrose;

class GildedRose {
    private static final String AGED_BRIE = "Aged Brie";
    private static final String BACKSTAGE_PASS = "Backstage passes to a TAFKAL80ETC concert";
    private static final String SULFURAS = "Sulfuras, Hand of Ragnaros";

    private static final int MIN_QUALITY = 0;
    private static final int MAX_QUALITY = 50;

    Item[] items;

    public GildedRose(Item[] items) {
        this.items = items;
    }

    public void updateQuality() {
        for (Item item : items) {
            updateItem(item);
        }
    }

    private void updateItem(Item item) {
        if (isSulfuras(item)) {
            return;
        }

        if (isAgedBrie(item)) {
            updateAgedBrie(item);
        } else if (isBackstagePass(item)) {
            updateBackstagePass(item);
        } else {
            updateNormalItem(item);
        }
    }

    private void updateNormalItem(Item item) {
        decreaseQuality(item, 1);

        item.sellIn = item.sellIn - 1;

        if (isExpired(item)) {
            decreaseQuality(item, 1);
        }
    }

    private void updateAgedBrie(Item item) {
        increaseQuality(item, 1);

        item.sellIn = item.sellIn - 1;

        if (isExpired(item)) {
            increaseQuality(item, 1);
        }
    }

    private void updateBackstagePass(Item item) {
        increaseQuality(item, 1);

        if (item.sellIn < 11) {
            increaseQuality(item, 1);
        }

        if (item.sellIn < 6) {
            increaseQuality(item, 1);
        }

        item.sellIn = item.sellIn - 1;

        if (isExpired(item)) {
            item.quality = 0;
        }
    }

    private static void increaseQuality(Item item, int amount) {
        if (item.quality < MAX_QUALITY) {
            item.quality = Math.min(MAX_QUALITY, item.quality + amount);
        }
    }

    private static void decreaseQuality(Item item, int amount) {
        if (item.quality > MIN_QUALITY) {
            item.quality = Math.max(MIN_QUALITY, item.quality - amount);
        }
    }

    private static boolean isExpired(Item item) {
        return item.sellIn < 0;
    }

    private static boolean isAgedBrie(Item item) {
        return item.name.equals(AGED_BRIE);
    }

    private static boolean isBackstagePass(Item item) {
        return item.name.equals(BACKSTAGE_PASS);
    }

    private static boolean isSulfuras(Item item) {
        return item.name.equals(SULFURAS);
    }
}
