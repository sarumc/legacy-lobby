<?php

declare(strict_types=1);

namespace saru\lobby\utils;

use saru\core\api\form\types\SimpleForm;
use saru\core\HPlayer;
use saru\core\utils\interfaces\Constants;
use saru\uhc\utils\FormsManager;
use pocketmine\utils\TextFormat;

final class FormUtils implements Constants {

    public function sendGameUI(HPlayer $player) : void {
        $form = new SimpleForm(
            function(HPlayer $player, $data) {
                if($data === null) {
                } else {
                    switch($data) {
                        case 0:
                            $player->sendMessage("STILL_IN_DEVELOPMENT");
                        break;

                        case 1:
                            FormsManager::getInstance()->sendForm($player, FormsManager::MENU);
                        break;

                        case 2:
                            $this->sendMMORPGUI($player);
                        break;
                    }
                }
            }
        );
        $form->setTitle(TextFormat::AQUA . "- " . TextFormat::WHITE . "Server(s)" . TextFormat::AQUA . " -");
        $form->setContent(TextFormat::GRAY . "Choose your server");
        $form->addButton(TextFormat::YELLOW . "SkyDefender", 0, "textures/items/diamond_sword");
        $form->addButton(TextFormat::BLUE . "UHC", 0, "textures/items/diamond_pickaxe");
        $form->addButton(TextFormat::GREEN . "....", 0, "textures/items/nether_star");
        $form->sendToPlayer($player);
    }

    private function sendMMORPGUI(HPlayer $player) : void {
        $form = new SimpleForm(
            function(HPlayer $player, $data) {
                if($data === null) {
                } else {
                    switch($data) {
                        case 0:
                            $player->sendMessage("STILL_IN_DEVELOPMENT");
                       break;

                        case 1:
                            $player->sendMessage("STILL_IN_DEVELOPMENT");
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