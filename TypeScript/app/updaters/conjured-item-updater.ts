import type { Item } from '../gilded-rose';
import { AbstractItemUpdater } from './abstract-item-updater';

const DEGRADATION = 2;

export class ConjuredItemUpdater extends AbstractItemUpdater {
  update(item: Item): void {
    this.decreaseQuality(item, DEGRADATION);

    this.age(item);

    if (this.isExpired(item)) {
      this.decreaseQuality(item, DEGRADATION);
    }
  }
}
