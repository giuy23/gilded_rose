<?php

namespace GildedRose\ItemUpdate;

use GildedRose\Item;

class AgeBrie
{

  public function update(Item $item): void
  {
    $item->sellIn--;

    // AUMENTA QUALITY MIENTRAS MÁS AÑEJO ES
    $item->quality++;

    // CALIDAD MÁXIMA 50
    $item->quality = min(50, $item->quality);
  }
}
