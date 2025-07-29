<?php

declare(strict_types = 1);

namespace saru\lobby\player;

use pocketmine\item\VanillaItems;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use saru\core\Core;
use saru\core\network\Network;
use saru\core\player\CustomPlayer;
use saru\lobby\items\custom\Cosmetics;
use saru\lobby\items\custom\GameSelector;
use saru\lobby\items\custom\Settings;
use saru\lobby\items\custom\Show;
use saru\lobby\utils\LobbyScoreboard;

final class PlayerSession {

    public CustomPlayer $player;

    public function __construct(CustomPlayer $player) {
        $this->player = $player;
    }

    public function getPlayer() : CustomPlayer {
        return $this->player;
    }

    public function sendLobbyInventory() : void {
        $this->player->getInventory()->clearAll();
        $this->player->getArmorInventory()->clearAll();

        // $lang = Core::getInstance()->translations[$this->player->getLang()];
        $this->player->getInventory()->setContents([
            (new GameSelector())->setCustomName("NAVIGATOR_ITEM"),
            (new Cosmetics())->setCustomName("COSMETICS_ITEM"),

            4 => (new Settings())->setCustomName("SETTINGS_ITEM"),

            7 => (new Show())->setCustomName("HIDE_ITEM"),
            8 => VanillaItems::ENDER_PEARL()->setCustomName("ENDER_BUFF_ITEM"),
        ]);
    }

    public function sendScoreboardLobby(): void {
        $player = $this->getPlayer();
        $scoreboard = new LobbyScoreboard($player);
        $player->setScoreboard($scoreboard);
        $scoreboard->update();
    }
}
