<?php

declare(strict_types=1);

namespace saru\lobby\items;

use pocketmine\item\Armor;

class Elytra extends Armor {

    public function getMaxStackSize() : int {
        return 1;
    }
}