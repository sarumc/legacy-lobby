<?php

namespace saru\lobby\items\custom;

use saru\core\api\form\types\SimpleForm;
use saru\lobby\LPlayer;
use pocketmine\block\BlockTypeIds;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Vector3;
use pocketmine\player\Player;

class Statistics extends Item {

    public function __construct() {
        parent::__construct(new ItemIdentifier(BlockTypeIds::MOB_HEAD), "Statistics");
    }

    public function onClickAir(Player $player, Vector3 $directionVector, array &$returnedItems) : ItemUseResult {
        $form = new SimpleForm(function (LPlayer $player, $data) {
            if(isset($data)) {
                
            }
        });
        $form->setTitle();
        $form->setContent();

        $player->sendForm($form);

        return parent::onClickAir($player, $directionVector, $returnedItems);
    }

}