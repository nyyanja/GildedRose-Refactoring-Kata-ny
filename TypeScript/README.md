# Gilded Rose

This is the Gilded Rose kata in TypeScript.

## Getting started

Install dependencies

```sh
npm install
```

## Run the unit tests

The reference suite uses Jest:

```sh
npm run test:jest
```

To run all tests in watch mode

```sh
npm run test:jest:watch
```

Type checking:

```sh
npx tsc --noEmit --skipLibCheck
```

## Architecture

The quality rules are split by item type:

- `GildedRose` iterates over the inventory;
- `ItemUpdaterFactory` selects an updater from the item name;
- each updater implements the `ItemUpdater` contract and owns one behaviour;
- `AbstractItemUpdater` contains the shared quality helpers and limits.

`Item` is defined in `app/gilded-rose.ts` and is intentionally unchanged. Its public fields
are still updated by the updater classes.

## Behaviour

- Normal items lose 1 quality per day, then 2 per day once expired.
- Aged Brie gains 1 quality per day, then 2 per day once expired.
- Sulfuras never changes.
- Backstage passes gain 1, 2 or 3 quality depending on the remaining days, then drop to 0
  after the concert.
- Conjured items lose 2 quality per day, then 4 per day once expired.

## Run the TextTest fixture from the Command-Line

_You may need to install `ts-node`_

```sh
npx ts-node test/golden-master-text-test.ts
```

Or with number of days as args:

```sh
npx ts-node test/golden-master-text-test.ts 10
```
