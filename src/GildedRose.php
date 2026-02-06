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
            // APLICANDO DISEÑO STRATEGY PATTERN
            $updateQualityServices->updateItem($item);
        }
    }
}
