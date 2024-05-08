<?php

declare(strict_types=1);

namespace hoku\lobby\items\custom;

use hoku\core\HPlayer;
use hoku\core\utils\FormManager;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemIds;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Vector3;
use pocketmine\player\Player;

class Cosmetics extends Item {

    public function __construct() {
        parent::__construct(new ItemIdentifier(ItemIds::EMERALD, 0), "Emerald");
    }

    public function onClickAir(Player $player, Vector3 $directionVector): ItemUseResult{
        if($player instanceof HPlayer) {
            (new FormManager())->sendCosmeticsForm($player);
        }

        return parent::onClickAir($player, $directionVector);
    }
}