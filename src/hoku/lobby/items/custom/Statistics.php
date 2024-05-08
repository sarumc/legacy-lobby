<?php

namespace hoku\lobby\items\custom;

use hoku\core\api\form\types\SimpleForm;
use hoku\core\HPlayer;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemIds;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Vector3;
use pocketmine\player\Player;

class Statistics extends Item {

    public function __construct() {
        parent::__construct(new ItemIdentifier(ItemIds::MOB_HEAD, 3), "Statistics");
    }

    public function onClickAir(Player $player, Vector3 $directionVector) : ItemUseResult {
        $form = new SimpleForm(function (HPlayer $player, $data) {
            if(isset($data)) {
                
            }
        });
        $form->setTitle();
        $form->setContent();

        $player->sendForm($form);

        return parent::onClickAir($player, $directionVector);
    }

}