<?php

declare(strict_types=1);

namespace saru\lobby\item;

use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemTypeIds;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use saru\lobby\entity\FireworkEntity;
use saru\core\player\CustomPlayer;

class Firework extends Item
{
    public function __construct()
    {
        parent::__construct(new ItemIdentifier(ItemTypeIds::FIREWORKS), 'Firework');
    }

    public function onClickAir(Player $player, Vector3 $directionVector, array &$returnedItems): ItemUseResult
    {
        if ($player instanceof CustomPlayer) {
            $entity = new FireworkEntity($player->getLocation(), null);
            $entity->spawnToAll();
            $this->pop();
        }
        return parent::onClickAir($player, $directionVector, $returnedItems);
    }
}
