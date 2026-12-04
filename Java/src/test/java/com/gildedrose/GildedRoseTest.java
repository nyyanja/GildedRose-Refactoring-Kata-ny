package com.gildedrose;

import org.junit.jupiter.api.Test;
import org.junit.jupiter.params.ParameterizedTest;
import org.junit.jupiter.params.provider.CsvSource;

import static org.junit.jupiter.api.Assertions.assertAll;
import static org.junit.jupiter.api.Assertions.assertEquals;

class GildedRoseTest {

    private static final String AGED_BRIE = "Aged Brie";
    private static final String BACKSTAGE_PASS = "Backstage passes to a TAFKAL80ETC concert";
    private static final String SULFURAS = "Sulfuras, Hand of Ragnaros";
    private static final String CONJURED = "Conjured Mana Cake";

    @ParameterizedTest(name = "sellIn={0}, quality={1} -> sellIn={2}, quality={3}")
    @CsvSource({
            "10, 20,  9, 19",
            "5,   0,  4,  0",
            "0,  20, -1, 18",
            "0,   1, -1,  0"
    })
    void a_normal_item_loses_quality(int sellIn, int quality, int expectedSellIn, int expectedQuality) {
        Item item = update(new Item("+5 Dexterity Vest", sellIn, quality));

        assertItem(item, expectedSellIn, expectedQuality);
    }

    @ParameterizedTest(name = "sellIn={0}, quality={1} -> sellIn={2}, quality={3}")
    @CsvSource({
            "2,  0,  1,  1",
            "0,  0, -1,  2",
            "2, 50,  1, 50",
            "0, 49, -1, 50"
    })
    void aged_brie_increases_quality(int sellIn, int quality, int expectedSellIn, int expectedQuality) {
        Item item = update(new Item(AGED_BRIE, sellIn, quality));

        assertItem(item, expectedSellIn, expectedQuality);
    }

    @ParameterizedTest(name = "sellIn={0}, quality={1} -> sellIn={2}, quality={3}")
    @CsvSource({
            "10, 80, 10, 80",
            "-1, 80, -1, 80"
    })
    void sulfuras_never_changes(int sellIn, int quality, int expectedSellIn, int expectedQuality) {
        Item item = update(new Item(SULFURAS, sellIn, quality));

        assertItem(item, expectedSellIn, expectedQuality);
    }

    @ParameterizedTest(name = "sellIn={0}, quality={1} -> sellIn={2}, quality={3}")
    @CsvSource({
            "15, 20, 14, 21",
            "11, 20, 10, 21",
            "10, 20,  9, 22",
            "6,  20,  5, 22",
            "5,  20,  4, 23",
            "0,  20, -1,  0",
            "-1,  0, -2,  0",
            "5,  49,  4, 50"
    })
    void backstage_pass_quality_follows_sell_in(int sellIn, int quality, int expectedSellIn, int expectedQuality) {
        Item item = update(new Item(BACKSTAGE_PASS, sellIn, quality));

        assertItem(item, expectedSellIn, expectedQuality);
    }

    @ParameterizedTest(name = "sellIn={0}, quality={1} -> sellIn={2}, quality={3}")
    @CsvSource({
            "10, 20,  9, 19",
            "0,  20, -1, 18"
    })
    void conjured_items_currently_behave_like_normal_items(int sellIn, int quality, int expectedSellIn, int expectedQuality) {
        Item item = update(new Item(CONJURED, sellIn, quality));

        assertItem(item, expectedSellIn, expectedQuality);
    }

    @ParameterizedTest(name = "sellIn={0}, quality={1} -> sellIn={2}, quality={3}")
    @CsvSource({
            "10, 20,  9, 19",
            "0,  20, -1, 18"
    })
    void an_unknown_item_behaves_like_a_normal_item(int sellIn, int quality, int expectedSellIn, int expectedQuality) {
        Item item = update(new Item("foo", sellIn, quality));

        assertItem(item, expectedSellIn, expectedQuality);
    }

    @Test
    void every_item_in_the_inventory_is_updated() {
        Item normal = new Item("+5 Dexterity Vest", 10, 20);
        Item brie = new Item(AGED_BRIE, 2, 0);
        Item sulfuras = new Item(SULFURAS, 10, 80);
        Item backstage = new Item(BACKSTAGE_PASS, 5, 20);

        new GildedRose(new Item[] { normal, brie, sulfuras, backstage }).updateQuality();

        assertAll(
                () -> assertItem(normal, 9, 19),
                () -> assertItem(brie, 1, 1),
                () -> assertItem(sulfuras, 10, 80),
                () -> assertItem(backstage, 4, 23)
        );
    }

    private static Item update(Item item) {
        new GildedRose(new Item[] { item }).updateQuality();
        return item;
    }

    private static void assertItem(Item item, int expectedSellIn, int expectedQuality) {
        assertAll(
                () -> assertEquals(expectedSellIn, item.sellIn, "sellIn"),
                () -> assertEquals(expectedQuality, item.quality, "quality")
        );
    }
}
