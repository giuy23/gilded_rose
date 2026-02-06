<?php

namespace GildedRose\ItemUpdate;

use GildedRose\Item;

class ConjuredMana {

  public function update(Item $item): void
  {
    $item->sellIn--;

    
  }
}