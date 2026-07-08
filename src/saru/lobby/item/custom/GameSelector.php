<?php

declare(strict_types=1);

namespace saru\lobby\item\custom;

use pocketmine\item\Compass;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemTypeIds;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;
use saru\core\orchestrator\models\ServerState;
use saru\core\database\Database;
use saru\core\player\CustomPlayer;
use saru\lobby\utils\SimpleLobbyForm;
use function count;

class GameSelector extends Compass
{
    public function __construct()
    {
        parent::__construct(new ItemIdentifier(ItemTypeIds::COMPASS), 'Navigator');
    }

    public function onClickAir(Player $player, Vector3 $directionVector, array &$returnedItems): ItemUseResult
    {
        if (!$player instanceof CustomPlayer) {
            return parent::onClickAir($player, $directionVector, $returnedItems);
        }

        $orchestrator = Database::getOrchestrator();

        $form = new SimpleLobbyForm(function (CustomPlayer $p, $data) use ($orchestrator): void {
            if ($data === null) {
                return;
            }

            if ($orchestrator === null) {
                $p->sendErrorMessage('CMD_LOBBY_NO_SERVERS');
                return;
            }

            try {
                $list = $orchestrator->listServers();
                $servers = $list->servers;
                if (!isset($servers[$data])) {
                    return;
                }

                $server = $servers[$data];
                $p->sendLocalizedMessage('CMD_LOBBY_TRANSFER_TO', [$server->game]);
                $p->transfer($server->address, $server->port);
            } catch (\Throwable) {
                $p->sendErrorMessage('CMD_LOBBY_NO_SERVERS');
            }
        });

        $form->setTitle(TextFormat::AQUA . '- ' . TextFormat::WHITE . 'Game Selector' . TextFormat::AQUA . ' -');

        $running = [];
        if ($orchestrator !== null) {
            try {
                $list = $orchestrator->listServers();
                foreach ($list->servers as $server) {
                    if ($server->state !== ServerState::Stopped) {
                        $running[] = $server;
                    }
                }
            } catch (\Throwable) {
            }
        }

        if (count($running) === 0) {
            $form->setContent(TextFormat::GRAY . 'No game servers available.');
        } else {
            $form->setContent(TextFormat::GRAY . 'Choose a server:');
            foreach ($running as $server) {
                $label = TextFormat::GREEN . $server->game . TextFormat::GRAY .
                    ' [' . $server->players . ' players]';
                $form->addButton($label);
            }
        }

        $form->send($player);
        return parent::onClickAir($player, $directionVector, $returnedItems);
    }
}
