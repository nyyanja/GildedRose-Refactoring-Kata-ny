import type { Item } from './gilded-rose';
import { ItemName } from './item-name';
import type { ItemUpdater } from './item-updater';
import { AgedBrieUpdater } from './updaters/aged-brie-updater';
import { BackstagePassUpdater } from './updaters/backstage-pass-updater';
import { ConjuredItemUpdater } from './updaters/conjured-item-updater';
import { NormalItemUpdater } from './updaters/normal-item-updater';
import { SulfurasUpdater } from './updaters/sulfuras-updater';

export class ItemUpdaterFactory {
  private readonly updaters: Record<string, ItemUpdater> = {
    [ItemName.AGED_BRIE]: new AgedBrieUpdater(),
    [ItemName.BACKSTAGE_PASS]: new BackstagePassUpdater(),
    [ItemName.SULFURAS]: new SulfurasUpdater(),
    [ItemName.CONJURED]: new ConjuredItemUpdater(),
  };

  private readonly normalItemUpdater = new NormalItemUpdater();

  create(item: Item): ItemUpdater {
    return this.updaters[item.name] ?? this.normalItemUpdater;
  }
}
