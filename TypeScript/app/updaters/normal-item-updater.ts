import type { Item } from '../gilded-rose';
import { AbstractItemUpdater } from './abstract-item-updater';

export class NormalItemUpdater extends AbstractItemUpdater {
  update(item: Item): void {
    this.degrade(item, 1);
  }
}
