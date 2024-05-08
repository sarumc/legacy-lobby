<?php

declare(strict_types=1);

namespace hoku\lobby\items\custom;

use hoku\core\HPlayer;
use pocketmine\item\Item;
use pocketmine\item\ItemFactory;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemIds;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use pocketmine\Server;
use pocketmine\utils\TextFormat;

class Show extends Item {

    public function __construct(){
        parent::__construct(new ItemIdentifier(ItemIds::LEVER, 0), "Lever");
    }

    public function onClickAir(Player $player, Vector3 $directionVector) : ItemUseResult {
        if($player instanceof HPlayer) {
            $player->sendMessage($player->translateMessage("SHOW"));

            foreach(Server::getInstance()->getOnlinePlayers() as $p) {
                $player->showPlayer($p);
            }

            $player->getInventory()->setItem(7, (new Hide())->setCustomName($player->getLangClass()->translates["HIDE_ITEM"]));
        }

        return parent::onClickAir($player, $directionVector);
    }
}