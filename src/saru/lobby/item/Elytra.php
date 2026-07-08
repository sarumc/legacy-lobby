<?php

declare(strict_types=1);

namespace saru\lobby\item;

use pocketmine\item\Armor;

class Elytra extends Armor
{
    public function getMaxStackSize(): int
    {
        return 1;
    }
}
