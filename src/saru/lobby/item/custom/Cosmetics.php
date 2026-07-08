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
use saru\core\player\CustomPlayer;
use saru\lobby\utils\SimpleLobbyForm;

use function scandir;
use function str_ends_with;
use function str_replace;

class Cosmetics extends Item
{
    public function __construct()
    {
        parent::__construct(new ItemIdentifier(ItemTypeIds::EMERALD), 'Cosmetics');
    }

    public function onClickAir(Player $player, Vector3 $directionVector, array &$returnedItems): ItemUseResult
    {
        if (!$player instanceof CustomPlayer) {
            return parent::onClickAir($player, $directionVector, $returnedItems);
        }

        $capesDir = __DIR__ . '/../../../../../resources/capes/';
        $capes = is_dir($capesDir) ? scandir($capesDir) : [];
        $capeFiles = [];
        foreach ($capes as $f) {
            if (str_ends_with($f, '.png')) {
                $capeFiles[] = str_replace('.png', '', $f);
            }
        }

        $form = new SimpleLobbyForm(function (CustomPlayer $p, $data) use ($capeFiles): void {
            if ($data === null) {
                return;
            }
            if ($data === 0) {
                // Remove cape
                $p->sendLocalizedMessage('CAPE_REMOVED');
                return;
            }
            $index = (int) $data - 1;
            if (isset($capeFiles[$index])) {
                $p->sendLocalizedMessage('CAPE_EQUIPPED', [$capeFiles[$index]]);
            }
        });

        $form->setTitle(TextFormat::GREEN . 'Capes');
        $form->setContent(TextFormat::GRAY . 'Choose a cape:');
        $form->addButton(TextFormat::RED . 'Remove Cape');

        foreach ($capeFiles as $name) {
            $form->addButton(TextFormat::YELLOW . $name);
        }

        if (count($capeFiles) === 0) {
            $form->setContent(TextFormat::GRAY . 'No capes available.');
        }

        $form->send($player);
        return parent::onClickAir($player, $directionVector, $returnedItems);
    }
}
