<?php

declare(strict_types=1);

namespace saru\lobby\items\custom;

use saru\core\utils\FormManager;
use saru\lobby\LPlayer;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemTypeIds;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Vector3;
use pocketmine\player\Player;

class Cosmetics extends Item {

    public function __construct() {
        parent::__construct(new ItemIdentifier(ItemTypeIds::EMERALD), "Emerald");
    }

    public function onClickAir(Player $player, Vector3 $directionVector, array &$returnedItems): ItemUseResult{
        if($player instanceof LPlayer) {
            (new FormManager())->sendCosmeticsForm($player);
        }

        return parent::onClickAir($player, $directionVector, $returnedItems);
    }
}