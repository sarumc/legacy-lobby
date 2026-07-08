<?php

declare(strict_types=1);

namespace saru\lobby\item\custom;

use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemTypeIds;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use pocketmine\Server;
use saru\core\player\CustomPlayer;

class Show extends Item
{
    public function __construct()
    {
        parent::__construct(new ItemIdentifier(ItemTypeIds::DYE), 'Show players');
    }

    public function onClickAir(Player $player, Vector3 $directionVector, array &$returnedItems): ItemUseResult
    {
        if (!$player instanceof CustomPlayer) {
            return parent::onClickAir($player, $directionVector, $returnedItems);
        }

        foreach (Server::getInstance()->getOnlinePlayers() as $p) {
            $player->showPlayer($p);
        }
        $player->sendLocalizedMessage('SHOW');

        $hide = new Hide();
        $hide->setCustomName('§aShow Players');
        $player->getInventory()->setItem(7, $hide);

        return parent::onClickAir($player, $directionVector, $returnedItems);
    }
}
