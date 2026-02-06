<?php

namespace GildedRose\Service;

use GildedRose\Item;
use GildedRose\ItemType\ItemsType;
use GildedRose\ItemUpdate\AgeBrie;
use GildedRose\ItemUpdate\AgeBried;
use GildedRose\ItemUpdate\BackStage;
use GildedRose\ItemUpdate\ConjuredMana;
use GildedRose\ItemUpdate\ItemNormal;
use GildedRose\ItemUpdate\Sulfuras;

class UpdateQualityService
{

  public function updateItem(Item $item): void
  {

    // ACTUALIZAR CADA PRODUCTO CON SU PROPIA LÓGICA
    switch ($item->name) {
      case 'Aged Brie':
        $model = new AgeBrie();
        break;
      case 'Backstage passes to a TAFKAL80ETC concert':
        $model = new BackStage();
        break;
      case 'Sulfuras, Hand of Ragnaros':
        $model = new Sulfuras();
        break;
      case 'Conjured Mana Cake':
        $model = new ConjuredMana();
        break;
      default:
        $model = new ItemNormal();
        break;
    }

    $model->update($item);
  }
}
