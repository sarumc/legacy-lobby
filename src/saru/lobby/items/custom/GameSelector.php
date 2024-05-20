<?php

declare(strict_types=1);

namespace saru\lobby\items\custom;

use saru\core\api\form\types\SimpleForm;
use saru\lobby\LPlayer;
use pocketmine\item\Compass;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemTypeIds;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;

class GameSelector extends Compass {

    public function __construct() {
        parent::__construct(new ItemIdentifier(ItemTypeIds::COMPASS), "Compass");
    }

    public function onClickAir(Player $player, Vector3 $directionVector, array &$returnedItems): ItemUseResult {
        if($player instanceof LPlayer) {
            $form = new SimpleForm(
                function(LPlayer $player, $data) {
                    if(isset($data)) {
                        switch($data) {
                            case 0:
                                $player->sendMessage($player->translateMessage("STILL_IN_DEVELOPMENT"));
                                break;

                            case 1:
                                //FormsManager::getInstance()->sendForm($player, FormsManager::MENU);
                                break;

                            case 2:
                                $this->sendMMORPGUI($player);
                                break;
                        }
                    }
                }
            );
            $form->setTitle($player->translateMessage("SERVERS_MENU_TITLE"));
            $form->setContent($player->translateMessage("SERVERS_MENU_DESCRIPTION"));
            //Edit here
            $form->addButton(TextFormat::YELLOW . "SkyDefender", 0, "textures/items/diamond_sword");
            $form->addButton(TextFormat::BLUE . "UHC", 0, "textures/items/diamond_pickaxe");
            $form->addButton(TextFormat::GREEN . "....", 0, "textures/items/nether_star");

            $form->sendToPlayer($player);
        }

        return parent::onClickAir($player, $directionVector, $returnedItems);
    }

    private function sendMMORPGUI(LPlayer $player) : void {
        $form = new SimpleForm(
            function(LPlayer $player, $data) {
                if($data === null) {
                } else {
                    switch($data) {
                        case 0:
                            $player->sendMessage($player->translateMessage("STILL_IN_DEVELOPMENT"));
                            break;

                        case 1:
                            $player->sendMessage($player->translateMessage("STILL_IN_DEVELOPMENT"));
                            break;
                    }
                }
            }
        );
        $form->setTitle(TextFormat::AQUA . "- " . TextFormat::WHITE . "Bushi(s)" . TextFormat::AQUA . " -");
        $form->setContent(TextFormat::GRAY . "Choose your server");
        $form->addButton(TextFormat::GRAY . "Bushi MMORPG #EU\n§bOffline");
        $form->addButton(TextFormat::GRAY . "Bushi MMORPG #NA\n§bOffline");
        $form->sendToPlayer($player);
    }
}