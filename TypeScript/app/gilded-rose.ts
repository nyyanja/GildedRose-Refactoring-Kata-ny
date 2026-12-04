export class Item {
  name: string;
  sellIn: number;
  quality: number;

  constructor(name, sellIn, quality) {
    this.name = name;
    this.sellIn = sellIn;
    this.quality = quality;
  }
}

const AGED_BRIE = 'Aged Brie';
const BACKSTAGE_PASS = 'Backstage passes to a TAFKAL80ETC concert';
const SULFURAS = 'Sulfuras, Hand of Ragnaros';

const MIN_QUALITY = 0;
const MAX_QUALITY = 50;

export class GildedRose {
  items: Array<Item>;

  constructor(items = [] as Array<Item>) {
    this.items = items;
  }

  updateQuality() {
    for (const item of this.items) {
      this.updateItem(item);
    }

    return this.items;
  }

  private updateItem(item: Item): void {
    if (this.isSulfuras(item)) {
      return;
    }

    if (this.isAgedBrie(item)) {
      this.updateAgedBrie(item);
    } else if (this.isBackstagePass(item)) {
      this.updateBackstagePass(item);
    } else {
      this.updateNormalItem(item);
    }
  }

  private updateNormalItem(item: Item): void {
    this.decreaseQuality(item, 1);

    item.sellIn = item.sellIn - 1;

    if (this.isExpired(item)) {
      this.decreaseQuality(item, 1);
    }
  }

  private updateAgedBrie(item: Item): void {
    this.increaseQuality(item, 1);

    item.sellIn = item.sellIn - 1;

    if (this.isExpired(item)) {
      this.increaseQuality(item, 1);
    }
  }

  private updateBackstagePass(item: Item): void {
    this.increaseQuality(item, 1);

    if (item.sellIn < 11) {
      this.increaseQuality(item, 1);
    }

    if (item.sellIn < 6) {
      this.increaseQuality(item, 1);
    }

    item.sellIn = item.sellIn - 1;

    if (this.isExpired(item)) {
      item.quality = 0;
    }
  }

  private increaseQuality(item: Item, amount: number): void {
    if (item.quality < MAX_QUALITY) {
      item.quality = Math.min(MAX_QUALITY, item.quality + amount);
    }
  }

  private decreaseQuality(item: Item, amount: number): void {
    if (item.quality > MIN_QUALITY) {
      item.quality = Math.max(MIN_QUALITY, item.quality - amount);
    }
  }

  private isExpired(item: Item): boolean {
    return item.sellIn < 0;
  }

  private isAgedBrie(item: Item): boolean {
    return item.name === AGED_BRIE;
  }

  private isBackstagePass(item: Item): boolean {
    return item.name === BACKSTAGE_PASS;
  }

  private isSulfuras(item: Item): boolean {
    return item.name === SULFURAS;
  }
}
