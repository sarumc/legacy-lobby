<?php

namespace saru\core;

use pocketmine\inventory\ArmorInventory;
use pocketmine\item\ArmorTypeInfo;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemTypeIds;
use pocketmine\utils\CloningRegistryTrait;
use saru\lobby\items\custom\Cosmetics;
use saru\lobby\items\custom\GameSelector;
use saru\lobby\items\custom\Hide;
use saru\lobby\items\custom\Settings;
use saru\lobby\items\custom\Show;
use saru\lobby\items\custom\Statistics;
use saru\lobby\items\Elytra;

/**
 * @method static Elytra ELYTRA()
 * @method static Cosmetics COSMETICS()
 * @method static GameSelector GAME_SELECTOR()
 * @method static Hide HIDE()
 * @method static Settings SETTINGS()
 * @method static Show SHOW()
 * @method static Statistics STATISTICS()
 */

class ExtraVanillaItems {
    use CloningRegistryTrait;

    protected static function register(string $name, Item $item) : void {
        self::_registryRegister($name, $item);
    }

    /**
     * @return Item[]
     */
    public static function getAll() : array {
        //phpstan doesn't support generic traits yet :(
        /** @var Item[] $result */
        $result = self::_registryGetAll();
        return $result;
    }

    protected static function setup() : void {
        self::register("emerald", new Cosmetics());
        self::register("compass", new GameSelector());
        self::register("redstone_torch", new Hide());
        self::register();
        self::register('elytra', new Elytra(new ItemIdentifier(ItemTypeIds::newId()), 'Elytra', new ArmorTypeInfo(0, 433, ArmorInventory::SLOT_CHEST), ["elytra"]));
    }
}