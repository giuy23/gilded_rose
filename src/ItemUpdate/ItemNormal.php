<?php

namespace GildedRose\ItemUpdate;

use GildedRose\Item;

class ItemNormal
{

  public function update(Item $item): void
  {
    $item->sellIn--;

    $quantityDecreased = 1;

    // SI LOS DÍAS A VENDER ES MENOR A CERO: QUALITY DISMINUYE EN 2
    if ($item->sellIn < 0) {
      $quantityDecreased = 2;
    }

    $item->quality -= $quantityDecreased;

    // CALIDAD MÍNIMA 0
    $item->quality = max(0, $item->quality);
  }
}
