import type { Item } from '../gilded-rose';
import { AbstractItemUpdater } from './abstract-item-updater';

export class BackstagePassUpdater extends AbstractItemUpdater {
  update(item: Item): void {
    this.increaseQuality(item, 1);

    if (item.sellIn < 11) {
      this.increaseQuality(item, 1);
    }

    if (item.sellIn < 6) {
      this.increaseQuality(item, 1);
    }

    this.age(item);

    if (this.isExpired(item)) {
      item.quality = 0;
    }
  }
}
