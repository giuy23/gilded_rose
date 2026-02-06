<?php

namespace GildedRose\ItemUpdate;

use GildedRose\Item;

class BackStage {

  public function update(Item $item): void
  {
    $item->sellIn--;

    
  }
}