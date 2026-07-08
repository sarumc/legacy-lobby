<?php

declare(strict_types=1);

namespace saru\lobby\utils;

use saru\core\player\Scoreboard;
use saru\core\network\Network;
use pocketmine\utils\TextFormat;
use saru\core\player\CustomPlayer;

use function count;

final class LobbyScoreboard extends Scoreboard
{
    private CustomPlayer $player;

    public function __construct(CustomPlayer $player)
    {
        $this->player = $player;
        parent::__construct('§l§bSaruMC', 'lobby');
    }

    public function update(): void
    {
        $lang    = $this->player->getLang() ?? 'en';
        $rank    = $this->player->getRank()->getDisplayName();
        $bananas = $this->player->getBananas();
        $hosts   = $this->player->getHosts();
        $online  = count(Network::getOnlinePlayers());

        $this->addLine(1, '§r――――――――――――――――――');
        $this->addLine(2, TextFormat::AQUA . ' §l» Info §r§7(' . $online . ')');
        $this->addLine(3, '   §f' . ($lang === 'fr' ? 'Grade' : 'Rank') . ': §b' . $rank);
        $this->addLine(4, '   §fBananes: §e' . $bananas);
        $this->addLine(5, '   §fHosts: §a' . $hosts);
        $this->addLine(6, '  ');
        $this->addLine(7, ' §l§bsaru.fun');
        $this->addLine(8, '――――――――――――――――――');
    }
}
