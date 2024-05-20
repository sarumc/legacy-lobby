<?php

declare(strict_types=1);

namespace saru\lobby\items\custom;

use saru\lobby\LPlayer;
use pocketmine\block\BlockTypeIds;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use pocketmine\Server;

class Show extends Item {

    public function __construct(){
        parent::__construct(new ItemIdentifier(BlockTypeIds::LEVER), "Lever");
    }

    public function onClickAir(Player $player, Vector3 $directionVector, array &$returnedItems) : ItemUseResult {
        if($player instanceof LPlayer) {
            $player->sendMessage($player->translateMessage("SHOW"));

            foreach(Server::getInstance()->getOnlinePlayers() as $p) {
                $player->showPlayer($p);
            }

            $player->getInventory()->setItem(7, (new Hide())->setCustomName($player->getLangClass()->translates["HIDE_ITEM"]));
        }

        return parent::onClickAir($player, $directionVector, $returnedItems);
    }
}