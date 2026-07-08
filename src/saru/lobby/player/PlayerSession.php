<?php

declare(strict_types=1);

namespace saru\lobby\player;

use pocketmine\item\VanillaItems;
use saru\core\player\CustomPlayer;
use saru\core\translation\TranslationManager;
use saru\lobby\item\custom\Cosmetics;
use saru\lobby\item\custom\GameSelector;
use saru\lobby\item\custom\Settings;
use saru\lobby\item\custom\Show;
use saru\lobby\utils\LobbyScoreboard;

final class PlayerSession
{
    public CustomPlayer $player;

    public function __construct(CustomPlayer $player)
    {
        $this->player = $player;
    }

    public function getPlayer(): CustomPlayer
    {
        return $this->player;
    }

    public function sendLobbyInventory(): void
    {
        $player = $this->player;
        $player->getInventory()->clearAll();
        $player->getArmorInventory()->clearAll();

        $lang = $player->getLang() ?? 'en';

        $gameSelector = new GameSelector();
        $gameSelector->setCustomName(TranslationManager::translate('NAVIGATOR_ITEM', $lang));

        $cosmetics = new Cosmetics();
        $cosmetics->setCustomName(TranslationManager::translate('COSMETICS_ITEM', $lang));

        $settings = new Settings();
        $settings->setCustomName(TranslationManager::translate('SETTINGS_ITEM', $lang));

        $hide = new Show();
        $hide->setCustomName(TranslationManager::translate('HIDE_ITEM', $lang));

        $enderPearl = VanillaItems::ENDER_PEARL();
        $enderPearl->setCustomName(TranslationManager::translate('ENDER_BUFF_ITEM', $lang));

        $player->getInventory()->setContents([
            0 => $gameSelector,
            1 => $cosmetics,
            4 => $settings,
            7 => $hide,
            8 => $enderPearl,
        ]);
    }

    public function sendScoreboardLobby(): void
    {
        $scoreboard = new LobbyScoreboard($this->player);
        $this->player->setScoreboard($scoreboard);
        $scoreboard->update();
    }
}
