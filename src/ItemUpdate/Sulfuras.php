<?php

namespace GildedRose\ItemUpdate;

use GildedRose\Item;

class Sulfuras {

  public function update(Item $item): void
  {
    $item->sellIn--;
  }
}