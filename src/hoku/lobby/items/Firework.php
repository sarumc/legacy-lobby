<?php

declare(strict_types=1);

namespace hoku\lobby\items;
use hoku\core\HPlayer;
use pocketmine\block\Block;
use pocketmine\entity\Location;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemIds;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\types\CacheableNbt;
use pocketmine\player\Player;
use hoku\lobby\entities\FireworkEntity;

class Firework extends Item{

    public function __construct(){
        parent::__construct(new ItemIdentifier(ItemIds::FIREWORKS, 0), "Firework Rocket");
    }

    public function onClickAir(Player $player, Vector3 $directionVector): ItemUseResult{
        $this->checkElytra($player);
        return parent::onClickAir($player, $directionVector);
    }

    public function onInteractBlock(Player $player, Block $blockReplace, Block $blockClicked, int $face, Vector3 $clickVector) : ItemUseResult {
        if(!$this->checkElytra($player) && $player instanceof HPlayer) {
            $location = Location::fromObject($blockReplace->getPosition()->add(0.5, 0, 0.5), $blockClicked->getPosition()->getWorld());
            $entity = new FireworkEntity($location, $player);

            if(($this->getNamedTag()->getTag("Fireworks")) !== null){
                $entity->getNetworkProperties()->setCompoundTag(16, new CacheableNbt($this->getNamedTag()));
            }
            $entity->spawnToAll();
        }

        $player->sendCustomSound("firework.launch", 100);
        if($player->isSurvival() || $player->isAdventure()) $this->pop();
        return parent::onInteractBlock($player, $blockReplace, $blockClicked, $face, $clickVector);
    }

    public function checkElytra(Player $player) : bool {
        if($player->getArmorInventory()->getChestplate() instanceof Elytra && $player->isGliding()) {
            $player->setMotion($player->getDirectionVector()->multiply(1.6));
            $player->sendCustomSound("firework.launch", 100);
            $this->pop();

            return true;
        }
        return false;
    }
}