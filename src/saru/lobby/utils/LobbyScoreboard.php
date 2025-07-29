<?php

declare(strict_types=1);

namespace saru\lobby\utils;

use saru\core\api\Scoreboard;
use saru\core\network\Network;
use pocketmine\utils\TextFormat;
use saru\core\player\CustomPlayer;

class LobbyScoreboard extends Scoreboard {

    private CustomPlayer $player;

    public function __construct(CustomPlayer $player) {
        $this->player = $player;
        parent::__construct("§l§bLobby", "lobby");
    }

    public function update(): void {
        $lang = $this->player->getLang();
        $rank = $this->player->getRank()->getDisplayName();
        $bananas = $this->player->getBananas();
        $hosts = $this->player->getHosts();
        $online = count(Network::getOnlinePlayers());

        $this->addLine(1, "§r––––––––––––––––––––––----------");
        $this->addLine(2, TextFormat::BLUE . " §l» Infos §r§7($online)");
        if ($lang === "fr") {
            $this->addLine(3, "   §fGrade: §b$rank");
            $this->addLine(4, "   §fBananes: §b$bananas");
        } else {
            $this->addLine(3, "   §fRank: §b$rank");
            $this->addLine(4, "   §fBananas: §b$bananas");
        }
        $this->addLine(5, "   §fHosts: §b$hosts");
        $this->addLine(6, "  ");
        $this->addLine(7, " §l§bhoku.fun");
        $this->addLine(8, "––––––––––––––––––––––----------");
    }
}
