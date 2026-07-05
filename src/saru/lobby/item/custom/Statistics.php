<?php

declare(strict_types=1);

namespace saru\lobby\item\custom;

use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemTypeIds;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;
use saru\core\database\Database;
use saru\core\player\CustomPlayer;
use saru\lobby\utils\SimpleLobbyForm;

class Statistics extends Item
{
    public function __construct()
    {
        parent::__construct(new ItemIdentifier(ItemTypeIds::PAPER), 'Statistics');
    }

    public function onClickAir(Player $player, Vector3 $directionVector, array &$returnedItems): ItemUseResult
    {
        if (!$player instanceof CustomPlayer) {
            return parent::onClickAir($player, $directionVector, $returnedItems);
        }

        $provider = Database::getProvider();
        if ($provider === null) {
            return parent::onClickAir($player, $directionVector, $returnedItems);
        }

        $playerId = $player->getPlayerID();
        if ($playerId === null) {
            return parent::onClickAir($player, $directionVector, $returnedItems);
        }

        $summary = $provider->executeSelect('player.select.summary', ['player_id' => (int) $playerId]);
        $data = $summary[0] ?? [];

        $rank    = $player->getRank()->getDisplayName();
        $bananas = $player->getBananas();
        $hosts   = $player->getHosts();
        $warns   = $data['warn_count'] ?? '0';
        $reports = $data['report_count'] ?? '0';
        $bans    = $data['ban_count'] ?? '0';

        $form = new SimpleLobbyForm(fn () => null);
        $form->setTitle(TextFormat::GOLD . 'Your Statistics');
        $form->setContent(
            TextFormat::YELLOW . 'Rank: ' . TextFormat::WHITE . $rank . "\n" .
            TextFormat::YELLOW . 'Bananas: ' . TextFormat::GOLD . $bananas . " \n" .
            TextFormat::YELLOW . 'Hosts: ' . TextFormat::AQUA . $hosts . "\n" .
            TextFormat::YELLOW . 'Warns: ' . TextFormat::RED . $warns . "\n" .
            TextFormat::YELLOW . 'Reports: ' . TextFormat::RED . $reports . "\n" .
            TextFormat::YELLOW . 'Bans: ' . TextFormat::DARK_RED . $bans
        );
        $form->addButton(TextFormat::GREEN . 'Close');

        $form->send($player);
        return parent::onClickAir($player, $directionVector, $returnedItems);
    }
}
