<?php

namespace GildedRose\ItemUpdate;

use GildedRose\Item;

class ConjuredMana
{

  public function update(Item $item): void
  {
    $item->sellIn--;

    // SI LOS DÍAS A VENDER ES MAYOR A CERO: QUALITY DISMINUYE EN 2 CASO EL DOBLE
    $quantityDecreased = 2;

    if ($item->sellIn < 0) {
      $quantityDecreased *= 2;
    }

    $item->quality -= $quantityDecreased;

    // CALIDAD MÍNIMA 0
    $item->quality = max(0, $item->quality);
  }
}
