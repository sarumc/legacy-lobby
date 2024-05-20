<?php

namespace saru\lobby;

use hoku\core\SPlayer;
use hoku\core\translation\English;
use hoku\core\translation\French;
use hoku\core\translation\Language;
use hoku\lobby\items\custom\Cosmetics;
use hoku\lobby\items\custom\GameSelector;
use hoku\lobby\items\custom\Settings;
use hoku\lobby\items\custom\Show;
use hoku\lobby\utils\Languages;
use pocketmine\item\VanillaItems;

class LPlayer extends SPlayer implements Languages {

    public function getLangClass() : Language {
        switch ($this->getLang()) {
            case "fr":
                (new French())->addTranslatable(self::FRENCH);
                break;

            case "en":
                (new English())->addTranslatable(self::ENGLISH);
                break;
        }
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