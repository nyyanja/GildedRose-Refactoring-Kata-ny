import { Item, GildedRose } from '@/gilded-rose';

const AGED_BRIE = 'Aged Brie';
const BACKSTAGE_PASS = 'Backstage passes to a TAFKAL80ETC concert';
const SULFURAS = 'Sulfuras, Hand of Ragnaros';
const CONJURED = 'Conjured Mana Cake';

type Case = [sellIn: number, quality: number, expectedSellIn: number, expectedQuality: number];

function update(item: Item): Item {
  return new GildedRose([item]).updateQuality()[0];
}

function expectItem(item: Item, expectedSellIn: number, expectedQuality: number): void {
  expect(item.sellIn).toBe(expectedSellIn);
  expect(item.quality).toBe(expectedQuality);
}

const normalItemCases: Case[] = [
  [10, 20, 9, 19],
  [5, 0, 4, 0],
  [0, 20, -1, 18],
  [0, 1, -1, 0],
];

const agedBrieCases: Case[] = [
  [2, 0, 1, 1],
  [0, 0, -1, 2],
  [2, 50, 1, 50],
  [0, 49, -1, 50],
];

const sulfurasCases: Case[] = [
  [10, 80, 10, 80],
  [-1, 80, -1, 80],
];

const backstagePassCases: Case[] = [
  [15, 20, 14, 21],
  [11, 20, 10, 21],
  [10, 20, 9, 22],
  [6, 20, 5, 22],
  [5, 20, 4, 23],
  [0, 20, -1, 0],
  [-1, 0, -2, 0],
  [5, 49, 4, 50],
];

const conjuredCases: Case[] = [
  [10, 20, 9, 18],
  [0, 20, -1, 16],
  [10, 1, 9, 0],
  [0, 3, -1, 0],
];

const unknownItemCases: Case[] = [
  [10, 20, 9, 19],
  [0, 20, -1, 18],
];

describe('Gilded Rose', () => {
  describe.each(normalItemCases)('normal item (sellIn=%i, quality=%i)', (sellIn, quality, expectedSellIn, expectedQuality) => {
    it(`becomes (sellIn=${expectedSellIn}, quality=${expectedQuality})`, () => {
      const item = update(new Item('+5 Dexterity Vest', sellIn, quality));

      expectItem(item, expectedSellIn, expectedQuality);
    });
  });

  describe.each(agedBrieCases)('aged brie (sellIn=%i, quality=%i)', (sellIn, quality, expectedSellIn, expectedQuality) => {
    it(`becomes (sellIn=${expectedSellIn}, quality=${expectedQuality})`, () => {
      const item = update(new Item(AGED_BRIE, sellIn, quality));

      expectItem(item, expectedSellIn, expectedQuality);
    });
  });

  describe.each(sulfurasCases)('sulfuras (sellIn=%i, quality=%i)', (sellIn, quality, expectedSellIn, expectedQuality) => {
    it(`becomes (sellIn=${expectedSellIn}, quality=${expectedQuality})`, () => {
      const item = update(new Item(SULFURAS, sellIn, quality));

      expectItem(item, expectedSellIn, expectedQuality);
    });
  });

  describe.each(backstagePassCases)('backstage pass (sellIn=%i, quality=%i)', (sellIn, quality, expectedSellIn, expectedQuality) => {
    it(`becomes (sellIn=${expectedSellIn}, quality=${expectedQuality})`, () => {
      const item = update(new Item(BACKSTAGE_PASS, sellIn, quality));

      expectItem(item, expectedSellIn, expectedQuality);
    });
  });

  describe.each(conjuredCases)('conjured item (sellIn=%i, quality=%i)', (sellIn, quality, expectedSellIn, expectedQuality) => {
    it(`degrades twice as fast and becomes (sellIn=${expectedSellIn}, quality=${expectedQuality})`, () => {
      const item = update(new Item(CONJURED, sellIn, quality));

      expectItem(item, expectedSellIn, expectedQuality);
    });
  });

  describe.each(unknownItemCases)('unknown item (sellIn=%i, quality=%i)', (sellIn, quality, expectedSellIn, expectedQuality) => {
    it(`behaves like a normal item and becomes (sellIn=${expectedSellIn}, quality=${expectedQuality})`, () => {
      const item = update(new Item('foo', sellIn, quality));

      expectItem(item, expectedSellIn, expectedQuality);
    });
  });

  it('updates every item in the inventory', () => {
    const normal = new Item('+5 Dexterity Vest', 10, 20);
    const brie = new Item(AGED_BRIE, 2, 0);
    const sulfuras = new Item(SULFURAS, 10, 80);
    const backstage = new Item(BACKSTAGE_PASS, 5, 20);

    new GildedRose([normal, brie, sulfuras, backstage]).updateQuality();

    expectItem(normal, 9, 19);
    expectItem(brie, 1, 1);
    expectItem(sulfuras, 10, 80);
    expectItem(backstage, 4, 23);
  });

  it('updates items across several days', () => {
    const normal = new Item('+5 Dexterity Vest', 2, 10);
    const brie = new Item(AGED_BRIE, 1, 0);
    const sulfuras = new Item(SULFURAS, 5, 80);
    const backstage = new Item(BACKSTAGE_PASS, 5, 20);

    const gildedRose = new GildedRose([normal, brie, sulfuras, backstage]);
    gildedRose.updateQuality();
    gildedRose.updateQuality();
    gildedRose.updateQuality();

    expectItem(normal, -1, 6);
    expectItem(brie, -2, 5);
    expectItem(sulfuras, 5, 80);
    expectItem(backstage, 2, 29);
  });
});
