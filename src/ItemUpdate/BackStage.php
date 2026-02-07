<?php

namespace GildedRose\ItemUpdate;

use GildedRose\Item;

class BackStage
{

  public function update(Item $item): void
  {
    $item->sellIn--;

    // SI SELLIN ES MENOR O IGUAL A CERO QUALITY ES 0
    if ($item->sellIn <= 0) {
      $item->quality = 0;
      return;
    }

    // AUMENTA QUALITY MIENTRAS MÁS AÑEJO ES
    $qualityIncreased = 1;

    if ($item->sellIn <= 5) {
      $qualityIncreased = 3;
    } else if ($item->sellIn <= 10) {
      $qualityIncreased = 2;
    }

    $item->quality += $qualityIncreased;

    // CALIDAD MÁXIMA 50
    $item->quality = min(50, $item->quality);
  }
}
