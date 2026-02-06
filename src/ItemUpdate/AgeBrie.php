<?php

namespace GildedRose\ItemUpdate;

use GildedRose\Item;

class AgeBrie {

  public function update(Item $item): void
  {
    $item->sellIn--;

    
  }
}