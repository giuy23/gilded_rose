<?php

namespace GildedRose\ItemType;

class  ItemsType
{

  public const ITEMS_LEGENDARIES = ['Sulfuras, Hand of Ragnaros'];

  public const VALUES_QUALITY = [
    'MAX' => 50,
    'MIN' => 0,
  ];

  public const ITEM_INCREASED_QUALITY = ['Aged Brie', 'Backstage passes to a TAFKAL80ETC concert'];

  public const ITEM_INCREADES_BY_DAY = [
    'Backstage passes to a TAFKAL80ETC concert' => [
      [
        'sellIn' => 5,
        'increasedIn' => 3,
      ],
      [
        'sellIn' => 10,
        'increasedIn' => 2,
      ],
    ],
  ];

  public const ITEM_DECREASED = [
    'Conjured Mana Cake' => 2,
  ];
}
