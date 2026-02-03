<?php

declare(strict_types=1);

namespace GildedRose;

use GildedRose\Service\UpdateQualityService;

// use Src\Service\UpdateQualityService;

final class GildedRose
{
    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {}

    public function updateQuality(): void
    {
        $updateQualityServices = new UpdateQualityService();

        foreach ($this->items as $item) {
            $item->sellIn--;

            // SI ES UN OBJETO LEGENGARIO, PASA AL SIGUIENTE ARTÍCULO
            if ($updateQualityServices->isObjectLegendary($item)) {
                continue;
            }

            $newItem = $updateQualityServices->updateQuality($item);

            if (is_object($newItem)) {
                $item->quality = $newItem->quality;
            }
        }
    }
}
