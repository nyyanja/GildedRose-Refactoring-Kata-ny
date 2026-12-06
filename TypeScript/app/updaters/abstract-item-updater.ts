import type { Item } from '../gilded-rose';
import type { ItemUpdater } from '../item-updater';

const MIN_QUALITY = 0;
const MAX_QUALITY = 50;

export abstract class AbstractItemUpdater implements ItemUpdater {
  abstract update(item: Item): void;

  protected increaseQuality(item: Item, amount: number): void {
    if (item.quality < MAX_QUALITY) {
      item.quality = Math.min(MAX_QUALITY, item.quality + amount);
    }
  }

  protected decreaseQuality(item: Item, amount: number): void {
    if (item.quality > MIN_QUALITY) {
      item.quality = Math.max(MIN_QUALITY, item.quality - amount);
    }
  }

  protected degrade(item: Item, amount: number): void {
    this.decreaseQuality(item, amount);

    this.age(item);

    if (this.isExpired(item)) {
      this.decreaseQuality(item, amount);
    }
  }

  protected age(item: Item): void {
    item.sellIn = item.sellIn - 1;
  }

  protected isExpired(item: Item): boolean {
    return item.sellIn < 0;
  }
}
