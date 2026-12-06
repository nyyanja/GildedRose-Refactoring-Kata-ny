import type { Item } from '../gilded-rose';
import { AbstractItemUpdater } from './abstract-item-updater';

export class AgedBrieUpdater extends AbstractItemUpdater {
  update(item: Item): void {
    this.increaseQuality(item, 1);

    this.age(item);

    if (this.isExpired(item)) {
      this.increaseQuality(item, 1);
    }
  }
}
