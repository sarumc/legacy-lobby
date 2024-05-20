<?php

declare(strict_types=1);

namespace saru\lobby\items;

use pocketmine\inventory\ArmorInventory;
use pocketmine\item\Armor;
use pocketmine\item\ArmorTypeInfo;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemTypeIds;

class Elytra extends Armor {

    public function __construct() {
        parent::__construct(new ItemIdentifier(/*ItemTypeIds::ELYTRA J'ai cherché mais j'ai pas trouvé comment récupérer l'id d'une pièce d'armur wtf*/), "Elytra", new ArmorTypeInfo(1, 432, ArmorInventory::SLOT_CHEST));
    }

    public function getMaxStackSize() : int {
        return 1;
    }
}