<?php

namespace GildedRose\ItemUpdate;

use GildedRose\Item;

class ItemNormal
{

  public function update(Item $item): void
  {
    $item->sellIn--;

    // SI LOS DÍAS A VENDER ES MAYOR A CERO: QUALITY DISMINUYE EN 1 CASO CONTRARIO 2
    $quantityDecreased = $item->sellIn > 0 ? 1 : 2;
    $item->quality -= $quantityDecreased;

    // CALIDAD MÍNIMA 0
    $item->quality = max(0, $item->quality);
  }
}
