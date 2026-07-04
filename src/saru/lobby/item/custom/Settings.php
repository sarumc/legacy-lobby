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

class Settings extends Item
{
    public function __construct()
    {
        parent::__construct(new ItemIdentifier(ItemTypeIds::CLOCK), 'Settings');
    }

    public function onClickAir(Player $player, Vector3 $directionVector, array &$returnedItems): ItemUseResult
    {
        if (!$player instanceof CustomPlayer) {
            return parent::onClickAir($player, $directionVector, $returnedItems);
        }

        $lang = $player->getLang() ?? 'en';
        $playerId = $player->getPlayerID();

        $form = new SimpleLobbyForm(function (CustomPlayer $p, $data) use ($playerId): void {
            if ($data === null || $playerId === null) {
                return;
            }

            $provider = Database::getProvider();
            if ($provider === null) {
                return;
            }

            match ((int) $data) {
                0 => $p->setLang($p->getLang() === 'fr' ? 'en' : 'fr'),
                1 => $provider->executeChange('player.settings.set', [
                    'player_id' => (int) $playerId,
                    'key' => 'toggle_pm',
                    'value' => 'toggle',
                ]),
                2 => $provider->executeChange('player.settings.set', [
                    'player_id' => (int) $playerId,
                    'key' => 'toggle_scoreboard',
                    'value' => 'toggle',
                ]),
            };

            $p->sendLocalizedMessage('SETTINGS_UPDATE');
        });

        $currentLang = $lang === 'fr' ? 'Français' : 'English';
        $form->setTitle(TextFormat::GOLD . 'Settings');
        $form->setContent(TextFormat::GRAY . 'Language: ' . TextFormat::WHITE . $currentLang);
        $form->addButton(TextFormat::YELLOW . 'Toggle Language (' . $currentLang . ')');
        $form->addButton(TextFormat::AQUA . 'Toggle Private Messages');
        $form->addButton(TextFormat::GREEN . 'Toggle Scoreboard');

        $form->send($player);
        return parent::onClickAir($player, $directionVector, $returnedItems);
    }
}
