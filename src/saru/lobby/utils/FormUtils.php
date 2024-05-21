<?php

declare(strict_types=1);

namespace saru\lobby\utils;

use saru\core\api\form\types\CustomForm;
use saru\core\api\form\types\SimpleForm;
use saru\core\SPlayer;
use saru\core\utils\interfaces\Constants;
use pocketmine\utils\TextFormat;

final class FormUtils implements Constants {

    public function sendGameUI(SPlayer $player) : void {
        $form = new SimpleForm(
            function(SPlayer $player, $data) {
                if($data === null) {
                } else {
                    switch($data) {
                        case 0:
                            $player->sendMessage("STILL_IN_DEVELOPMENT");
                        break;

                        case 1:
                            //TODO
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
        $form->addButton(TextFormat::BLUE . "UHC", 0, "textures/items/apple");
        $form->addButton(TextFormat::GREEN . "....", 0, "textures/items/nether_star");
        $player->sendForm($form);
    }

    public function sendSettingsUI(SPlayer $player) : void {
        $form = new CustomForm(
            function (SPlayer $player, $data) {

            }
            );

        $form->setTitle($player->translateMessage("SETTINGS_TITLE_UI"));
        //je me souviens plus comment on met des boutons "binaires" (en mode tu coches ou décoches
        $player->sendForm($form);
    }

    private function sendMMORPGUI(SPlayer $player) : void {
        $form = new SimpleForm(
            function(SPlayer $player, $data) {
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