import type { Item } from '../gilded-rose';
import { AbstractItemUpdater } from './abstract-item-updater';

export class NormalItemUpdater extends AbstractItemUpdater {
  update(item: Item): void {
    this.decreaseQuality(item, 1);

    this.age(item);

    if (this.isExpired(item)) {
      this.decreaseQuality(item, 1);
    }
  }
}
