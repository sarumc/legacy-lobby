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

class Hide extends Item {

    public function __construct(){
        parent::__construct(new ItemIdentifier(ItemIds::REDSTONE_TORCH, 0), "Redstone Torch");
    }

    public function onClickAir(Player $player, Vector3 $directionVector) : ItemUseResult {
        if($player instanceof HPlayer) {
            $player->sendMessage($player->translateMessage("HIDE"));

            foreach(Server::getInstance()->getOnlinePlayers() as $players) {
                $player->hidePlayer($players);
            }

            $player->getInventory()->setItem(7, (new Show())->setCustomName($player->getLangClass()->translates["SHOW_ITEM"]));
        }

        return parent::onClickAir($player, $directionVector);
    }
}