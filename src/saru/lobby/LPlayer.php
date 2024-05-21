<?php

namespace saru\lobby;

use saru\core\SPlayer;
use saru\core\translation\English;
use saru\core\translation\French;
use saru\core\translation\Language;
use saru\lobby\items\custom\Cosmetics;
use saru\lobby\items\custom\GameSelector;
use saru\lobby\items\custom\Settings;
use saru\lobby\items\custom\Show;
use saru\lobby\utils\Languages;
use pocketmine\item\VanillaItems;

class LPlayer extends SPlayer implements Languages {

    public function getLangClass() : Language {
        return match ($this->getLang()) {
            "fr" => (new French())->addTranslatable(self::FRENCH),
            "en" => (new English())->addTranslatable(self::ENGLISH)
        };
    }

    public function sendLobbyInventory() : void {
        $this->getInventory()->clearAll();
        $this->getArmorInventory()->clearAll();

        $lang = $this->getLangClass();
        $this->getInventory()->setContents([
            (new GameSelector())->setCustomName($lang->translates["NAVIGATOR_ITEM"]),
            (new Cosmetics())->setCustomName($lang->translates["COSMETICS_ITEM"]),

            4 => (new Settings())->setCustomName($lang->translates["SETTINGS_ITEM"]),

            7 => (new Show())->setCustomName($lang->translates["HIDE_ITEM"]),
            8 => VanillaItems::ENDER_PEARL()->setCustomName($lang->translates["ENDER_BUFF_ITEM"]),
        ]);
    }
}