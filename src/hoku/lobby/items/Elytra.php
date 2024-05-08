<?php

declare(strict_types=1);

namespace hoku\lobby\items;

use pocketmine\inventory\ArmorInventory;
use pocketmine\item\Armor;
use pocketmine\item\ArmorTypeInfo;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemIds;

class Elytra extends Armor {

    public function __construct() {
        parent::__construct(new ItemIdentifier(ItemIds::ELYTRA, 0), "Elytra", new ArmorTypeInfo(1, 432, ArmorInventory::SLOT_CHEST));
    }

    public function getMaxStackSize() : int {
        return 1;
    }
}