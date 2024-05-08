<?php

declare(strict_types=1);

namespace hoku\lobby\items\custom;

use hoku\core\HPlayer;
use hoku\core\utils\Utils;
use pocketmine\item\Item;
use pocketmine\item\ItemFactory;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemIds;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use pocketmine\Server;
use pocketmine\utils\TextFormat;

class Settings extends Item {

    public function __construct() {
        parent::__construct(new ItemIdentifier(ItemIds::MOB_HEAD, 0), "Mob Head");
    }

    public function onClickAir(Player $player, Vector3 $directionVector) : ItemUseResult {
        if($player instanceof HPlayer) {
            (new Utils)->sendSettingsForm($player);
        }

        return parent::onClickAir($player, $directionVector);
    }
}