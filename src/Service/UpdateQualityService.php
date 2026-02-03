<?php
namespace GildedRose\Service;

use GildedRose\Item;
use GildedRose\ItemType\ItemsType;

class UpdateQualityService
{

  public function isObjectLegendary(Item $item): bool
  {
    return in_array($item->name, ItemsType::ITEMS_LEGENDARIES, true);
  }

  public function updateQuality(Item $item): ?object
  {
    $dataOperation = [
      'operation' => 'DECREASED',
      'value_to_update' => 1,
    ];

    if (in_array($item->name, ItemsType::ITEM_INCREASED_QUALITY, true)) {
      $dataOperation['operation'] = 'INCREASED';

      // SI EXISTE, EL VALOR DEPENDE DEL DÍA
      if (isset(ItemsType::ITEM_INCREADES_BY_DAY[$item->name])) {

        foreach (ItemsType::ITEM_INCREADES_BY_DAY[$item->name] as $rule) {

          // BUSCA EL VALOR QUE AUMENTA POR EL DÍA QUE TIENE
          if ($item->sellIn <= $rule['sellIn']) {

            $dataOperation['value_to_update'] = $rule['increasedIn'];
            break;
          }
        }
      }
    } else {

      if (isset(ItemsType::ITEM_DECREASED[$item->name])) {
        $dataOperation['value_to_update'] *= ItemsType::ITEM_DECREASED[$item->name];
      }
    }

    $newItem = $this->validateByParameters($dataOperation, $item);
    return $newItem;
  }

  private function validateByParameters(array $data, Item $item): object
  {
    $newItem = clone $item;

    if (isset(ItemsType::ITEM_INCREADES_BY_DAY[$item->name]) && $item->sellIn <= 0) {
      $newItem->quality = 0;
      return $newItem;
    }

    if ($data['operation'] === 'DECREASED' && $item->sellIn < 0) {
      $data['value_to_update'] *= 2;
    }

    if ($data['operation'] === 'DECREASED') {
      $newItem->quality -= $data['value_to_update'];
    } else {
      $newItem->quality += $data['value_to_update'];
    }

    $newItem->quality = max(
      ItemsType::VALUES_QUALITY['MIN'],
      min(ItemsType::VALUES_QUALITY['MAX'], $newItem->quality)
    );

    return $newItem;
  }
}
