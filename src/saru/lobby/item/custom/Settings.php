<?php

declare(strict_types=1);

namespace saru\lobby\items\custom;

use pocketmine\block\BlockTypeIds;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use saru\core\utils\Utils;
use saru\lobby\LPlayer;

class Settings extends Item {

    public function __construct() {
        parent::__construct(new ItemIdentifier(BlockTypeIds::MOB_HEAD), "Mob Head");
    }

    public function onClickAir(Player $player, Vector3 $directionVector, array &$returnedItems) : ItemUseResult {
        if($player instanceof LPlayer) {
            (new Utils)->sendSettingsForm($player);
        }

        return parent::onClickAir($player, $directionVector, $returnedItems);
    }
}