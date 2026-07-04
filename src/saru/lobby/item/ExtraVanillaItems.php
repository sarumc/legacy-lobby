<?php

declare(strict_types=1);

namespace saru\lobby\item;

use pocketmine\inventory\ArmorInventory;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemTypeIds;
use pocketmine\item\VanillaItems;
use ReflectionClass;

final class ExtraVanillaItems extends VanillaItems {

	public static function ELYTRA() : Elytra {
		static $item = null;
		if ($item === null) {
			$id = ItemTypeIds::ELYTRA;
			$item = new Elytra(new ItemIdentifier($id), 'Elytra');
		}
		return clone $item;
	}
}
