import type { Item } from '../gilded-rose';
import { AbstractItemUpdater } from './abstract-item-updater';

export class SulfurasUpdater extends AbstractItemUpdater {
  update(_item: Item): void {
    // Sulfuras is legendary: neither sellIn nor quality ever changes.
  }
}
